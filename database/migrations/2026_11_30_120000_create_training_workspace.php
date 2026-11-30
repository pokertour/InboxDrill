<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_modules', function (Blueprint $table) {
            $table->id();
            $table->string('title', 140);
            $table->string('locale', 2);
            $table->json('lesson');
            $table->timestamps();
        });
        Schema::create('audience_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->uuid('entra_group_id')->nullable()->unique();
            $table->timestamps();
        });
        Schema::create('audience_group_user', function (Blueprint $table) {
            $table->foreignId('audience_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('source', 12);
            $table->primary(['audience_group_id', 'user_id', 'source']);
        });
        Schema::create('training_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_module_id')->constrained();
            $table->index('training_module_id');
            $table->foreignId('invitation_campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $table->string('name', 140);
            $table->string('title', 140);
            $table->string('locale', 2);
            $table->json('lesson');
            $table->timestamps();
        });
        Schema::create('training_run_group', function (Blueprint $table) {
            $table->foreignId('training_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audience_group_id')->constrained();
            $table->primary(['training_run_id', 'audience_group_id']);
        });
        Schema::create('training_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->boolean('correct')->nullable();
            $table->unique(['training_run_id', 'user_id']);
            $table->index(['user_id', 'completed_at']);
        });
        Schema::create('training_enrollment_group', function (Blueprint $table) {
            $table->foreignId('training_enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('audience_group_id')->constrained();
            $table->primary(['training_enrollment_id', 'audience_group_id']);
            $table->index('audience_group_id');
        });

        foreach (require database_path('data/training-library.php') as $module) {
            DB::table('training_modules')->insert([
                'title' => $module['title'],
                'locale' => $module['locale'],
                'lesson' => json_encode($module['lesson'], JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach (['training_enrollment_group', 'training_enrollments', 'training_run_group', 'training_runs', 'audience_group_user', 'audience_groups', 'training_modules'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
