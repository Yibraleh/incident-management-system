<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->unsignedBigInteger('it_member_id')->nullable()->after('user_id');
            $table->foreign('it_member_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('problems', function (Blueprint $table) {
            $table->dropForeign(['it_member_id']);
            $table->dropColumn('it_member_id');
        });
    }
};
