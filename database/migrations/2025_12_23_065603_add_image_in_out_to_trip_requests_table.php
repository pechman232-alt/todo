<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trip_requests', function (Blueprint $table) {
            $table->string('image_in_path')->nullable()->after('image_path');   // or after 'remark'
            $table->string('image_out_path')->nullable()->after('image_in_path');
        });
    }

    public function down(): void
    {
        Schema::table('trip_requests', function (Blueprint $table) {
            $table->dropColumn(['image_in_path', 'image_out_path']);
        });
    }
};
