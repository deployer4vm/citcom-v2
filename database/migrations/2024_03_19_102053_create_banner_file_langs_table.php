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
        Schema::create('banner_file_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('banner_file_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('banner_file_id')->references('id')->on('banner_files')
                ->cascadeOnDelete();

            $table->primary(['banner_file_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_file_langs');
    }
};
