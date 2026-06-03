<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename table coffee_tables to cabangs
        Schema::rename('coffee_tables', 'cabangs');

        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign key first if exists, then rename column, then re-add constrained
            // In SQLite or Laravel 10+, renameColumn is native.
            $table->renameColumn('coffee_table_id', 'cabang_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('cabang_id', 'coffee_table_id');
        });

        Schema::rename('cabangs', 'coffee_tables');
    }
};
