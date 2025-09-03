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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('cadre_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('rank_id')->nullable()->constrained()->onDelete('set null');
            $table->string('position')->nullable();
            $table->enum('status', ['active', 'inactive', 'on-leave', 'retired'])->default('active');
            $table->date('join_date')->nullable();
            $table->string('avatar')->nullable();
            $table->string('cno')->nullable(); // Control number
            $table->string('psn')->nullable(); // PSN number
            $table->string('salary_scheme')->nullable(); // e.g. CH02/4, COM03/2
            $table->date('appointment_date')->nullable();
            $table->date('last_promotion_date')->nullable();
            $table->date('retirement_date')->nullable();
            $table->integer('years_of_service')->nullable();
            $table->enum('pension_status', ['pending', 'approved', 'rejected'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
