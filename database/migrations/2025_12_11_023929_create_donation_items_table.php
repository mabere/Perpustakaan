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
        Schema::create('donation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained('donations')->onDelete('cascade');
            $table->string('book_title', 250);
            $table->string('author', 150)->nullable();
            $table->string('publisher', 150)->nullable();
            $table->string('year', 4)->nullable();
            $table->integer('quantity')->default(1);
            $table->string('condition', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('book_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_items');
    }
};
