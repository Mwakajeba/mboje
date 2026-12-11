<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expense_records', function (Blueprint $table) {
            $table->date('expense_date')->nullable()->after('expense_group_id');
            $table->index('expense_date');
        });

        DB::table('expense_records')
            ->whereNull('expense_date')
            ->update(['expense_date' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        Schema::table('expense_records', function (Blueprint $table) {
            $table->dropIndex(['expense_date']);
            $table->dropColumn('expense_date');
        });
    }
};
