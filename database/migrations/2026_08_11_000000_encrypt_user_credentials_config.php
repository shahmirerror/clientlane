<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_credentials', function (Blueprint $table) {
            $table->text('config_encrypted')->nullable();
        });

        DB::table('user_credentials')->orderBy('id')->each(function (object $credential): void {
            $plainJson = is_string($credential->config) ? $credential->config : json_encode($credential->config, JSON_THROW_ON_ERROR);

            DB::table('user_credentials')
                ->where('id', $credential->id)
                ->update(['config_encrypted' => Crypt::encryptString($plainJson ?: '{}')]);
        });

        Schema::table('user_credentials', function (Blueprint $table) {
            $table->dropColumn('config');
        });

        Schema::table('user_credentials', function (Blueprint $table) {
            $table->renameColumn('config_encrypted', 'config');
        });
    }

    public function down(): void
    {
        Schema::table('user_credentials', function (Blueprint $table) {
            $table->json('config_plain')->nullable();
        });

        DB::table('user_credentials')->orderBy('id')->each(function (object $credential): void {
            DB::table('user_credentials')
                ->where('id', $credential->id)
                ->update(['config_plain' => Crypt::decryptString($credential->config)]);
        });

        Schema::table('user_credentials', function (Blueprint $table) {
            $table->dropColumn('config');
        });

        Schema::table('user_credentials', function (Blueprint $table) {
            $table->renameColumn('config_plain', 'config');
        });
    }
};
