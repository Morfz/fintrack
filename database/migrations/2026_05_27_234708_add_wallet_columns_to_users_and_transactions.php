<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('initial_cash', 19, 4)->default(2000000.00);
            $table->decimal('initial_bank', 19, 4)->default(10000000.00);
            $table->decimal('initial_ewallet', 19, 4)->default(1500000.00);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('wallet')->default('Cash');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['initial_cash', 'initial_bank', 'initial_ewallet']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('wallet');
        });
    }
};
