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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('animal_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('asking_price', 12, 2);
            $table->char('currency', 3)->default('UGX');
            $table->text('description')->nullable();
            $table->boolean('messages_enabled')->default(true);
            $table->string('status')->default('active');
            $table->timestamp('sold_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
