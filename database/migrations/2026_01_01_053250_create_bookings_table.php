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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('booking_code')->unique(); 
        
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
        $table->foreignId('service_id')->constrained('services'); 
        
        
        $table->foreignId('employee_id')->nullable()->constrained('users'); 
        
        $table->dateTime('booking_date'); 
        
        
        $table->enum('status', ['pending', 'confirmed', 'processing', 'completed', 'canceled'])->default('pending');
        
        
        $table->decimal('total_price', 12, 2);
        
       
        $table->decimal('employee_commission', 12, 2)->default(0); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
