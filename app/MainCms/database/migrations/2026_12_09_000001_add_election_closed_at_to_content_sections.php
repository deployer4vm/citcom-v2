<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_sections', function (Blueprint $table) {
            $table->dateTime('election_closed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('content_sections', function (Blueprint $table) {
            $table->dropColumn('election_closed_at');
        });
    }
};
