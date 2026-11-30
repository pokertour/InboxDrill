<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BootstrapAdmin extends Command
{
    protected $signature = 'inboxdrill:bootstrap';

    protected $description = 'Create the initial administrator and print the one-time password';

    public function handle(): int
    {
        $credentials = DB::transaction(function (): ?array {
            $claimed = DB::table('installation_flags')->insertOrIgnore(['name' => 'bootstrap-admin']);

            if (! $claimed || User::exists()) {
                return null;
            }

            $email = Str::lower(trim((string) config('inboxdrill.admin_email')));
            Validator::make(['email' => $email], ['email' => 'required|email:rfc|max:254'])->validate();

            $password = Str::random(32);
            $user = new User(['name' => 'InboxDrill Admin', 'email' => $email, 'password' => $password]);
            $user->role = Role::Admin;
            $user->must_change_password = true;
            $user->save();

            return [$email, $password];
        });

        if ($credentials) {
            $this->line('InboxDrill initial administrator: '.$credentials[0]);
            $this->line('InboxDrill temporary password: '.$credentials[1]);
        }

        return self::SUCCESS;
    }
}
