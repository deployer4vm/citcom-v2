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
        Schema::table('members', function (Blueprint $table) {
            $table->text('industry_id')->after('company_type')->nullable();
            $table->string('lat')->after('company_address')->nullable();
            $table->string('long')->after('lat')->nullable();
            $table->string('company_phone')->after('company_website');
            $table->string('company_email')->after('company_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->text('industry_id')->after('company_type')->nullable();
            $table->string('lat')->after('company_address')->nullable();
            $table->string('long')->after('lat')->nullable();
            $table->string('company_phone')->after('company_website');
            $table->string('company_email')->after('company_phone');
        });
    }
};
