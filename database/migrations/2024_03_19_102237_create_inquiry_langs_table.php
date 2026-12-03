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
        Schema::create('inquiry_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('inquiry_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('name')->nullable();
            $table->text('body')->nullable();
            $table->text('after_body')->nullable();

            $table->foreign('inquiry_id')->references('id')->on('inquiries')
                ->cascadeOnDelete();

            $table->primary(['inquiry_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_langs');
    }
};
