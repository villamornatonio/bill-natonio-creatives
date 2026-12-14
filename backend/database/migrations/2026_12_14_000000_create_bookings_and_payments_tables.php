<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('couple_names');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->date('event_date')->index();
            $table->string('location');
            $table->string('package_name')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('status')->default('enquiry')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('paid_at')->index();
            $table->string('method')->nullable();
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_payments');
        Schema::dropIfExists('bookings');
    }
};
