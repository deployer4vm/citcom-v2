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
        Schema::create('gallery_file_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('file_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('file_id')->references('id')->on('gallery_files')
                ->cascadeOnDelete();

            $table->primary(['file_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_file_langs');
    }
};
