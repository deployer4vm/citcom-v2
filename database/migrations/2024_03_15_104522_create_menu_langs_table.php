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
        Schema::create('menu_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('menu_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->string('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('menu_id')->references('id')->on('menu')
                ->cascadeOnDelete();

            $table->primary(['menu_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_langs');
    }
};
