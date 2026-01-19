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
        Schema::create('staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['manager', 'waiter', 'chef', 'cashier', 'delivery'])->default('waiter');
            $table->boolean('is_active')->default(true);
            $table->date('hired_date');
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('commission_rate', 5, 2)->nullable()->comment('percentage');
            $table->timestamps();
            
            $table->unique(['restaurant_id', 'user_id']);
            $table->index(['restaurant_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_assignments');
    }
};
