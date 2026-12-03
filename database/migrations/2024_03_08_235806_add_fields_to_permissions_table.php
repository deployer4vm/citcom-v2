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
        Schema::table('permissions', function (Blueprint $table) {
            $table->integer('level')->after('id')->default(0);
            $table->text('parent')->after('level')->nullable();
            $table->text('parent_path')->after('parent')->nullable();
            $table->string('label')->after('name')->nullable();
            $table->text('description')->after('label')->nullable();
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->string('label')->after('name')->nullable();
            $table->integer('level')->after('label');
            $table->boolean('with_permission')->after('level')->default(false);
            $table->boolean('locked')->after('with_permission')->default(false)
                ->comment('1 = cant be deleted , 0 = can be deleted');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn(['level', 'parent_path', 'label']);
        });

        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn(['label', 'level', 'with_permission', 'locked']);
        });
    }
};
