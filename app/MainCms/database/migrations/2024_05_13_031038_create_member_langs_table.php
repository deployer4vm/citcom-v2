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
        Schema::create('member_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('member_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());
            $table->string('company_name');
            $table->string('business_cores');
            $table->text('description')->nullable();
            $table->text('it_training')->nullable();
            $table->text('it_hardware_procurement')->nullable();
            $table->text('reasons')->nullable();
            $table->text('expectations')->nullable();
            $table->text('contributions')->nullable();

            $table->foreign('member_id')->references('id')->on('members')
                ->cascadeOnDelete();

            $table->primary(['member_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_langs');
    }
};
