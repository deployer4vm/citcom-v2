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
        Schema::create('tag_types', function (Blueprint $table) {
            $table->unsignedBigInteger('tag_id');
            $table->bigInteger('tagable_id');
            $table->string('tagable_type');

            $table->foreign('tag_id')->references('id')->on('tags')
                ->cascadeOnDelete();

            $table->primary(['tag_id', 'tagable_id', 'tagable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_types');
    }
};
