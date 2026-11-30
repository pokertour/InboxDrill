<?php

namespace App\Services;

use App\Models\TrainingModule;
use App\Models\TrainingRun;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrainingAssignment
{
    public function create(TrainingModule $module, string $name, array $groupIds): TrainingRun
    {
        return DB::transaction(function () use ($module, $name, $groupIds) {
            $members = DB::table('audience_group_user')
                ->join('users', 'users.id', '=', 'audience_group_user.user_id')
                ->where('users.active', true)->whereIn('audience_group_id', $groupIds)
                ->distinct()->orderBy('user_id')->limit(5001)
                ->get(['user_id', 'audience_group_id'])
                ->groupBy('user_id');

            if ($members->isEmpty() || $members->sum(fn ($groups) => $groups->count()) > 5000) {
                throw ValidationException::withMessages(['groupIds' => __('training.members_limit')]);
            }

            $run = TrainingRun::create([
                'training_module_id' => $module->id, 'name' => $name, 'title' => $module->title,
                'locale' => $module->locale, 'lesson' => $module->lesson,
            ]);
            $run->groups()->attach($groupIds);

            foreach ($members->keys()->chunk(250) as $ids) {
                DB::table('training_enrollments')->insert($ids->map(fn ($id) => [
                    'training_run_id' => $run->id, 'user_id' => $id,
                ])->values()->all());
            }

            $rows = $run->enrollments()->pluck('id', 'user_id');
            $links = $members->flatMap(fn ($groups, $id) => $groups->map(fn ($group) => [
                'training_enrollment_id' => $rows[$id], 'audience_group_id' => $group->audience_group_id,
            ])->all());
            foreach ($links->chunk(250) as $chunk) {
                DB::table('training_enrollment_group')->insert($chunk->values()->all());
            }

            return $run;
        });
    }
}
