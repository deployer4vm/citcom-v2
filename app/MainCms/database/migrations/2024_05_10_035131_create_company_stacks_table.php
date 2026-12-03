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
        Schema::create('company_stacks', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->unsignedBigInteger('parent')->default(0);
            $table->text('parent_path')->nullable();
            $table->integer('level')->default(0);
            $table->boolean('with_child')->default(false)->comment('1 = with child , 0 = without child');
            $table->text('position')->nullable();
            $table->boolean('locked')->default(false)->comment('1 = cant be deleted , 0 = can be deleted');
            $table->bigInteger('hits')->default(0);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletesTz('deleted_at', 0);

            $table->foreign('created_by')->references('id')->on('users')
                ->onDelete('SET NULL');
            $table->foreign('updated_by')->references('id')->on('users')
                ->onDelete('SET NULL');
            $table->foreign('deleted_by')->references('id')->on('users')
                ->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_stacks');
    }
};
