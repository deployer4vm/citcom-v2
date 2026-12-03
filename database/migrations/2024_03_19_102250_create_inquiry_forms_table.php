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
        Schema::create('inquiry_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inquiry_id');
            $table->ipAddress('ip_address');
            $table->json('fields')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->unsignedBigInteger('read_by')->nullable();
            $table->dateTime('submit_time');
            $table->timestamps();

            $table->foreign('inquiry_id')->references('id')->on('inquiries')
                ->cascadeOnDelete();
            $table->foreign('read_by')->references('id')->on('users')
                ->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_forms');
    }
};
