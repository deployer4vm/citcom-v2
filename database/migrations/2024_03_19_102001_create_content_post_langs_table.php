<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('content_post_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('post_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('title')->nullable();
            $table->text('intro')->nullable();
            $table->text('content')->nullable();

            $table->foreign('post_id')->references('id')->on('content_posts')
                ->cascadeOnDelete();

            $table->primary(['post_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_post_langs');
    }
};
