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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->after('email')->unique();
            $table->boolean('email_verified')->after('username')->default(false);
            $table->boolean('active')->after('email_verified_at')->default(false);
            $table->timestamp('active_at')->after('active')->nullable();
            $table->string('phone')->after('active_at')->nullable();;
            $table->json('avatar')->after('phone')->nullable();
            $table->bigInteger('userable_id')->after('avatar') ->nullable()
                ->comment('id relation');
            $table->string('userable_type')->after('userable_id')->nullable()
                ->comment('model relation');
            $table->boolean('locked')->after('userable_type')->default(false)
                ->comment('1 = cant be deleted , 0 = can be deleted');
            $table->json('notif_setting')->after('remember_token')->nullable();
            $table->text('note')->after('notif_setting')->nullable();
            $table->string('provider')->after('note')->nullable();
            $table->string('provider_id')->after('provider')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletesTz('deleted_at', 0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'email_verified', 'active', 'active_at',
                'phone', 'avatar', 'userable_id', 'userable_type', 'locked', 'note',
                'provider', 'provider_id'
            ]);
        });
    }
};
