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
        Schema::create('content_posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id');
            $table->boolean('multiple_lang')->default(false);
            $table->text('category_id')->nullable();
            $table->string('slug')->index();
            $table->json('cover')->nullable();
            $table->json('banner')->nullable();
            $table->json('addon_fields')->nullable();
            $table->string('posted_by_alias')->nullable();
            $table->timestamp('publish_time')->nullable();
            $table->timestamp('publish_end')->nullable();
            $table->json('config');
            $table->json('custom_fields')->nullable();
            $table->json('seo')->nullable();
            $table->unsignedBigInteger('template_id')->nullable();
            $table->boolean('selected')->default(false)->comment('1 = selected, 0 not selected');
            $table->integer('position');
            $table->boolean('publish')->default(true)->comment('1 = publish, 0 draft');
            $table->boolean('public')->default(true)->comment('1 = public, 0 = not public');
            $table->boolean('detail')->default(true)->comment('1 = have a view, 0 = not have a view');
            $table->tinyInteger('approval')->default(1)->comment('0 = rejected, 1 = approved, 2 = pending');
            $table->boolean('locked')->default(false)->comment('1 = cant be deleted , 0 = can be deleted');
            $table->bigInteger('hits')->default(0);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletesTz('deleted_at', 0);

            $table->foreign('section_id')->references('id')
                ->on('content_sections')->cascadeOnDelete();
            $table->foreign('template_id')->references('id')->on('templates')
                ->onDelete('SET NULL');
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
        Schema::dropIfExists('content_posts');
    }
};
