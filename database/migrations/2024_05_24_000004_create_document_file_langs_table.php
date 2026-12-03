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
        Schema::create('document_file_langs', function (Blueprint $table) {
            $table->unsignedBigInteger('document_file_id')->index();
            $table->string('lang', 5)->default(app()->getLocale());

            $table->string('title')->nullable();
            $table->text('description')->nullable();

            $table->foreign('document_file_id')->references('id')->on('document_files')
                ->cascadeOnDelete();
            $table->primary(['document_file_id', 'lang']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('document_file_langs');
    }
};
