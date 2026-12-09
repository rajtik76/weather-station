<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rain_reports', function (Blueprint $table): void {
            $table->string('precipitation', 8)->nullable()->after('detected');
        });

        DB::table('rain_reports')->where('raining', true)->update(['precipitation' => 'rain']);
        DB::table('rain_reports')->where('raining', false)->update(['precipitation' => 'none']);

        Schema::table('rain_reports', function (Blueprint $table): void {
            $table->dropColumn('raining');
        });
    }
};
