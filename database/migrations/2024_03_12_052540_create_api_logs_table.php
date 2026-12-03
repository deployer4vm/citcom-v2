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
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('host');
            $table->string('path');
            $table->text('params')->nullable();
            $table->text('headers')->nullable();
            $table->text('body')->nullable();
            $table->dateTime('request_send');
            $table->integer('response_code');
            $table->text('response_headers');
            $table->text('response_body');
            $table->dateTime('response_received')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
