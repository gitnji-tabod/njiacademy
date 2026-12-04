<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('levels')->where('code', 1)->where('name', 'HND Year 1')->update(['name' => 'HND Level 100']);
        DB::table('levels')->where('code', 2)->where('name', 'HND Year 2')->update(['name' => 'HND Level 200']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('levels')->where('code', 1)->where('name', 'HND Level 100')->update(['name' => 'HND Year 1']);
        DB::table('levels')->where('code', 2)->where('name', 'HND Level 200')->update(['name' => 'HND Year 2']);
    }
};
