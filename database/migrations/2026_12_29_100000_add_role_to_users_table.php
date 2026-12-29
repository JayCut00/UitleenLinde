<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('lid');
        });

        // Ria en Henk waren al vrijwilliger voordat er rollen waren.
        DB::table('users')
            ->whereIn('email', ['ria@linde.nl', 'henk@linde.nl'])
            ->update(['role' => 'vrijwilliger']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
