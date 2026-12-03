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
        Schema::create('inquiry_field_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('inquiry_field_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->text('label')->nullable();
            $table->text('placeholder')->nullable();

            $table->foreign('inquiry_field_id')->references('id')->on('inquiry_fields')
                ->cascadeOnDelete();

            $table->primary(['inquiry_field_id', 'lang']);;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_field_langs');
    }
};
