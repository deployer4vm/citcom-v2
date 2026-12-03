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
        Schema::create('gallery_category_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('name')->nullable();
            $table->text('description')->nullable();

            $table->foreign('category_id')->references('id')->on('gallery_categories')
                ->cascadeOnDelete();

            $table->primary(['category_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_category_langs');
    }
};
