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
        Schema::create('leave', function (Blueprint $table) { // Table name 'leave' as requested
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('leave_type');
            $table->date('begin_date');
            $table->date('end_date');
            $table->integer('number_leave');
            $table->boolean('is_approved');
            $table->foreignId('approved_by')->constrained('users'); // Linking to user_id of manager
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
