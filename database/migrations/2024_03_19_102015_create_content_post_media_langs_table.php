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
        Schema::create('content_post_media_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('media_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('media_id')->references('id')->on('content_post_medias')
                ->cascadeOnDelete();

            $table->primary(['media_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_post_media_langs');
    }
};
