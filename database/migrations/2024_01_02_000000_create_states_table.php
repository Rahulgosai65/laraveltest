<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('state');
            $table->integer('state_code')->nullable();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->string('created_by')->nullable();
            $table->string('modified_by')->nullable();
            $table->timestamps();
            
            $table->unique(['state_code', 'country_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};