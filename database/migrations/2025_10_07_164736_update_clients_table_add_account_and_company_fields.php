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
        Schema::table('clients', function (Blueprint $table) {
            // Account Details
            $table->string('client_name')->after('id');
            $table->string('email')->unique()->after('client_name');
            $table->string('password')->after('email');
            $table->string('mobile')->nullable()->after('password');
            $table->string('address')->nullable()->after('mobile');
            $table->string('account_name')->nullable()->after('address');
            $table->string('account_number')->nullable()->after('account_name');
            $table->string('sort_code')->nullable()->after('account_number');

            // Company Details
            $table->string('company_name')->nullable()->after('sort_code');
            $table->string('official_website')->nullable()->after('company_name');
            $table->string('office_address')->nullable()->after('official_website');
            $table->string('company_contact_number')->nullable()->after('office_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            //
        });
    }
};
