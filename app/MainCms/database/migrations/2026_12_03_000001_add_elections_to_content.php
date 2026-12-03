<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_sections', function (Blueprint $table) {
            $table->boolean('election_enabled')->default(false);
            $table->string('election_status', 16)->default('draft');
            $table->dateTime('election_starts_at')->nullable();
            $table->dateTime('election_ends_at')->nullable();
        });

        Schema::table('content_posts', function (Blueprint $table) {
            $table->unique(['id', 'section_id'], 'content_posts_election_candidate_unique');
        });

        Schema::create('content_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('content_sections')->restrictOnDelete();
            $table->unsignedBigInteger('post_id');
            $table->foreignId('member_id')->constrained('members')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('created_at');
            $table->unique(['section_id', 'member_id']);
            $table->index(['section_id', 'post_id']);
            $table->foreign(['post_id', 'section_id'])->references(['id', 'section_id'])
                ->on('content_posts')->restrictOnDelete()->restrictOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_votes');
        Schema::table('content_posts', function (Blueprint $table) {
            $table->dropUnique('content_posts_election_candidate_unique');
        });
        Schema::table('content_sections', function (Blueprint $table) {
            $table->dropColumn([
                'election_enabled', 'election_status', 'election_starts_at', 'election_ends_at',
            ]);
        });
    }
};
