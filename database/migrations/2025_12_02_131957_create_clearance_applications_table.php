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
        Schema::create('clearance_applications', function (Blueprint $table) {
            $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('student_name');
                $table->string('student_nim');
                $table->string('program_study')->nullable();
                $table->string('faculty')->nullable();
                $table->enum('status', [
                    'draft','submitted','returned','staff_reviewed','head_review','approved','rejected'
                ])->default('draft');
                $table->foreignId('staff_id')->nullable()->constrained('users');
                $table->text('staff_note')->nullable();
                $table->foreignId('head_id')->nullable()->constrained('users');
                $table->text('head_note')->nullable();
                $table->unsignedSmallInteger('serial_number')->nullable(); 
                $table->string('clearance_number', 50)->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->string('pdf_path')->nullable();
                $table->string('qr_code_value')->nullable();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clearanc_applications');
    }
};
