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
        Schema::create('banner_files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('banner_id');
            $table->boolean('multiple_lang')->default(false);
            $table->tinyInteger('type')->comment('0 = image, 1 = video, 2 = text');
            $table->tinyInteger('image_type')->nullable()->comment('0 = image upload, 1 = image fileman, 2 = image url');
            $table->tinyInteger('video_type')->nullable()->comment('0 = video upload, 1 = video youtube');
            $table->text('file')->nullable();
            $table->text('thumbnail')->nullable();
            $table->text('url')->nullable();
            $table->json('config')->nullable();
            $table->json('custom_fields')->nullable();
            $table->integer('position');
            $table->boolean('publish')->default(true)->comment('1 = publish, 0 draft');
            $table->boolean('public')->default(true)->comment('1 = public, 0 = not public');
            $table->boolean('locked')->default(false)->comment('1 = cant be deleted , 0 = can be deleted');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletesTz('deleted_at', 0);

            $table->foreign('banner_id')->references('id')
                ->on('banners')
                ->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')
                ->onDelete('SET NULL');
            $table->foreign('updated_by')->references('id')->on('users')
                ->onDelete('SET NULL');
            $table->foreign('deleted_by')->references('id')->on('users')
                ->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_files');
    }
};
