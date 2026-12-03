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
        Schema::create('banner_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('banner_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('name')->nullable();
            $table->text('description')->nullable();

            $table->foreign('banner_id')->references('id')->on('banners')
                ->cascadeOnDelete();

            $table->primary(['banner_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banner_langs');
    }
};
