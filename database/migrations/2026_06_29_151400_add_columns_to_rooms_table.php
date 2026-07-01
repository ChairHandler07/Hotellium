<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('room_type');
            $table->integer('max_guests')->default(2)->after('phone');
            $table->enum('status', ['available', 'maintenance'])->default('available')->after('max_guests');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['phone', 'max_guests', 'status']);
        });
    }
};
