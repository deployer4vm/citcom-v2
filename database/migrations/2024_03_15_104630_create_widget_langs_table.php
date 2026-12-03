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
        Schema::create('widget_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('widget_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('widget_id')->references('id')->on('widgets')
                ->cascadeOnDelete();

            $table->primary(['widget_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('widget_langs');
    }
};
