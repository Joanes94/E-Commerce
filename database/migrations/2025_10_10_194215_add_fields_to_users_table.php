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
    public function up(): void
    {
    Schema::table('users', function (Blueprint $table) {
        $table->string('firstname')->after('id');
        $table->string('lastname')->after('firstname');
        $table->enum('gender', ['Homme', 'Femme'])->nullable()->after('lastname');
        $table->string('address')->nullable()->after('email');
        $table->string('phone')->nullable()->after('address');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['firstname', 'lastname', 'gender', 'address', 'phone']);
    });
    }
};
