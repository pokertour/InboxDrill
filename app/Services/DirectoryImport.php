<?php

namespace App\Services;

use App\Models\AudienceGroup;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DirectoryImport
{
    public const LIMIT = 500;

    public function csv(string $path): array
    {
        $stream = fopen($path, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages(['csv' => __('training.invalid_csv')]);
        }

        try {
            $first = fgets($stream);
            $separator = str_contains((string) $first, ';') ? ';' : ',';
            rewind($stream);
            $header = fgetcsv($stream, separator: $separator, escape: '');
            $header = array_map(fn ($column) => strtolower(trim(Str::replaceStart("\xEF\xBB\xBF", '', (string) $column))), $header ?: []);
            $name = array_search('name', $header, true);
            $email = array_search('email', $header, true);
            if ($name === false || $email === false) {
                throw ValidationException::withMessages(['csv' => __('training.invalid_csv')]);
            }

            $rows = [];
            $line = 1;
            while (($row = fgetcsv($stream, separator: $separator, escape: '')) !== false) {
                $line++;
                if ($row === [null]) {
                    continue;
                }

                $data = $this->normalize($row[$name] ?? null, $row[$email] ?? null);
                if (! $data || count($rows) >= self::LIMIT) {
                    throw ValidationException::withMessages(['csv' => __('training.invalid_row', ['row' => $line])]);
                }

                $rows[] = $data;
            }

            return $rows;
        } finally {
            fclose($stream);
        }
    }

    public function normalize(mixed $name, mixed $email): ?array
    {
        if (! is_string($name) || ! is_string($email) || ! mb_check_encoding($name.$email, 'UTF-8')) {
            return null;
        }

        $row = ['name' => trim($name), 'email' => Str::lower(trim($email))];
        $valid = Validator::make($row, ['name' => 'required|string|max:120', 'email' => 'required|email:rfc|max:254'])->passes();

        return $valid ? $row : null;
    }

    public function save(array $rows, ?AudienceGroup $group = null, bool $synchronize = false): int
    {
        return DB::transaction(function () use ($rows, $group, $synchronize) {
            if ($group) {
                $expected = $group->entra_group_id;
                $group = AudienceGroup::lockForUpdate()->findOrFail($group->id);
                abort_if($synchronize && $group->entra_group_id !== $expected, 409);
            }

            $ids = [];
            foreach (collect($rows)->unique('email') as $row) {
                $user = User::query()->firstOrCreate(['email' => $row['email']], [
                    'name' => $row['name'], 'password' => Str::random(32),
                ]);
                if ($user->wasRecentlyCreated) {
                    $user->forceFill(['role' => 'learner', 'must_change_password' => true])->save();
                }
                $ids[] = $user->id;
            }

            if ($group) {
                $source = $synchronize ? 'entra' : 'manual';
                $memberships = DB::table('audience_group_user')->where('audience_group_id', $group->id)->where('source', $source);
                if ($synchronize) {
                    $memberships->whereNotIn('user_id', $ids)->delete();
                }
                foreach (array_chunk($ids, 250) as $chunk) {
                    DB::table('audience_group_user')->insertOrIgnore(array_map(fn ($id) => [
                        'audience_group_id' => $group->id, 'user_id' => $id, 'source' => $source,
                    ], $chunk));
                }
            }

            return count($ids);
        });
    }
}
