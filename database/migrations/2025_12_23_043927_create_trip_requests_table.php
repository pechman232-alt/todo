<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trip_requests', function (Blueprint $table) {
                $table->id();
                $table->string('department');            // e.g. IT
                $table->date('request_date');           // 23-12-2025
                $table->time('request_time');           // 13:00:00
                $table->string('purpose');              // "Go to Computer shop"
                $table->text('remark')->nullable();     // "Car"
                $table->string('image_path')->nullable(); // store image filename/path
                $table->string('status')->default('pending'); // pending/approved/rejected
                $table->timestamps();
        
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_requests');
    }
};
