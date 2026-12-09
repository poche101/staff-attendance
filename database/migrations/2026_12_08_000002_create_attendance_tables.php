<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iperform_user_id')->unique();
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('department')->nullable();
            $table->string('designation')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        // "meeting_sessions" because Laravel already owns a table called "sessions"
        Schema::create('meeting_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40);
            $table->string('title');
            $table->date('date');
            $table->string('department')->nullable();      // empty = every member
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('registered_at')->nullable(); // set once the register has been saved
            $table->timestamps();
            $table->index(['date', 'type']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_session_id')->constrained('meeting_sessions')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->string('status', 10);                   // present | late | absent | excused
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['meeting_session_id', 'member_id']);
        });

        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('month', 7);
            $table->boolean('ok');
            $table->unsignedInteger('records')->default(0);
            $table->text('message')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('meeting_sessions');
        Schema::dropIfExists('members');
    }
};
