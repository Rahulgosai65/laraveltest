<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code');
            $table->string('customer');
            $table->text('address')->nullable();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->string('pin_code')->nullable();
            $table->string('phone_no')->nullable();
            $table->string('email_id')->nullable();
            $table->string('web_address')->nullable();
            $table->string('gstin', 15)->nullable();
            $table->string('pan', 10)->nullable();
            $table->string('payment_terms')->nullable();
            $table->string('contact_person');
            $table->string('designation')->nullable();
            $table->string('contact_phone_no')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('contact_email_id')->nullable();
            $table->boolean('sms_report')->default(false);
            $table->boolean('sms_invoice')->default(false);
            $table->boolean('email_report')->default(false);
            $table->boolean('email_invoice')->default(false);
            $table->string('created_by')->nullable();
            $table->string('modified_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};