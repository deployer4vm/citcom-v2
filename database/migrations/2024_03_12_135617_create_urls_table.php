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
        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique()->index();
            $table->string('module')->nullable();
            $table->unsignedBigInteger('urlable_id')->nullable();
            $table->string('urlable_type')->nullable();
            $table->boolean('locked')->default(false)
                ->comment('1 = cant be deleted , 0 = can be deleted');
            $table->timestamps();
            $table->softDeletesTz('deleted_at', 0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('urls');
    }
};
