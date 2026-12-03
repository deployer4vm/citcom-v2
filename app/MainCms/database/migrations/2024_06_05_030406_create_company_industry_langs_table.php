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
        Schema::create('company_industry_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('industry_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('name');
            $table->text('description')->nullable();

            $table->foreign('industry_id')->references('id')->on('company_industries')
                ->cascadeOnDelete();

            $table->primary(['industry_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_industry_langs');
    }
};
