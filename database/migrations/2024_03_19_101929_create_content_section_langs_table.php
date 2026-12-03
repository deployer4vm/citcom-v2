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
        Schema::create('content_section_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('section_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('name')->nullable();
            $table->text('description')->nullable();

            $table->foreign('section_id')->references('id')->on('content_sections')
                ->cascadeOnDelete();

            $table->primary(['section_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_section_langs');
    }
};
