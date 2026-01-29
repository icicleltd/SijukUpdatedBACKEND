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
        Schema::create('restaurant_applications', function (Blueprint $table) {
            $table->id();
            $table->string('restaurant_name');
            $table->string('restaurant_email')->unique();
            $table->string('restaurant_phone');
            $table->text('restaurant_address');
            $table->string('restaurant_city');
            $table->string('restaurant_state')->nullable();
            $table->string('restaurant_country');
            $table->string('restaurant_postal_code')->nullable();
            $table->text('restaurant_description')->nullable();
            $table->string('owner_name');
            $table->string('owner_email')->unique();
            $table->string('owner_phone');
            $table->text('business_license')->nullable();
            $table->text('additional_info')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_applications');
    }
};
