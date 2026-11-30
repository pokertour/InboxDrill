<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('viewer');
            $table->boolean('must_change_password')->default(false);
            $table->boolean('active')->default(true);
        });

        Schema::create('installation_flags', function (Blueprint $table) {
            $table->string('name')->primary();
        });

        Schema::create('sso_identities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 20);
            $table->string('identity_hash', 64);
            $table->unique(['provider', 'identity_hash']);
            $table->unique(['user_id', 'provider']);
        });

        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('subject', 180);
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users');
            $table->string('name', 120);
            $table->string('subject', 180);
            $table->text('body');
            $table->string('transport', 16);
            $table->unsignedInteger('revision')->default(1);
            $table->timestamp('launched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            $table->string('status', 16)->default('queued');
            $table->timestamp('updated_at')->nullable();
            $table->unique(['campaign_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('message_templates');
        Schema::dropIfExists('sso_identities');
        Schema::dropIfExists('installation_flags');

        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['role', 'must_change_password', 'active']));
    }
};
