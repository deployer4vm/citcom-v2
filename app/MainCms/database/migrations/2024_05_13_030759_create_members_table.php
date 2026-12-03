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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->boolean('multiple_lang')->default(false);
            $table->string('slug')->index();
            $table->string('company_type');
            $table->unsignedBigInteger('province_id');
            $table->unsignedBigInteger('city_id');
            $table->text('company_address');
            $table->string('company_website');
            $table->year('year_start');
            $table->integer('number_of_employees');
            $table->text('category_id')->nullable();
            $table->text('file_compro')->nullable();
            $table->text('url_compro')->nullable();
            $table->text('stack_id')->nullable();
            $table->string('c_level_name');
            $table->string('c_level_position');
            $table->string('c_level_email')->unique();
            $table->string('c_level_phone');
            $table->text('c_level_others')->nullable();
            $table->tinyInteger('revenue')->comment('1 = <5M, 2 = 5-15M, 3=15-50M, 4 = >50M')->nullable();
            $table->string('funding')->nullable();
            $table->json('cover')->nullable();
            $table->json('banner')->nullable();
            $table->json('config');
            $table->json('custom_fields')->nullable();
            $table->json('seo')->nullable();
            $table->boolean('selected')->default(false)->comment('1 = selected, 0 not selected');
            $table->integer('position');
            $table->boolean('detail')->default(true)->comment('1 = have a view, 0 = not have a view');
            $table->tinyInteger('approval')->default(2)->comment('0 = rejected, 1 = approved, 2 = pending');
            $table->boolean('locked')->default(false)->comment('1 = cant be deleted , 0 = can be deleted');
            $table->bigInteger('hits')->default(0);

            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletesTz('deleted_at', 0);

            $table->foreign('user_id')->references('id')
            ->on('users')->cascadeOnDelete();
            $table->foreign('province_id')->references('id')
            ->on('regional_provinces')->cascadeOnDelete();
            $table->foreign('city_id')->references('id')
            ->on('regional_cities')->cascadeOnDelete();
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
        Schema::dropIfExists('members');
    }
};
