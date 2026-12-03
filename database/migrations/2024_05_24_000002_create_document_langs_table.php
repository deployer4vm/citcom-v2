<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('document_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('document_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());

            $table->string('name');
            $table->text('description')->nullable();

            $table->foreign('document_id')->references('id')->on('documents')
                ->cascadeOnDelete();
            $table->primary(['document_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('document_langs');
    }
};
