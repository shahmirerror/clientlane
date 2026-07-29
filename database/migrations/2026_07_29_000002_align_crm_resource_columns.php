<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
        });

        Schema::table('emails', function (Blueprint $table) {
            $table->timestamp('sent_at')->nullable();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date']);
        });

        Schema::table('emails', function (Blueprint $table) {
            $table->dropColumn('sent_at');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['city', 'state', 'country']);
        });
    }
};
