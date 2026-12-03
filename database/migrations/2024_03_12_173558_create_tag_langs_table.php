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
        Schema::create('tag_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('tag_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->string('name')->nullable();
            $table->text('description')->nullable();

            $table->foreign('tag_id')->references('id')->on('tags')
                ->cascadeOnDelete();

            $table->primary(['tag_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_langs');
    }
};
