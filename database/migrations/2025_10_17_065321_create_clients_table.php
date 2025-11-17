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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->enum('sex', ['Male', 'Female']);
            $table->integer('age');
            $table->string('email');
            $table->string('contact_number');
            $table->enum('region', [
                'Region I – Ilocos Region',
                'Region II – Cagayan Valley',
                'Region III – Central Luzon',
                'Region IV-A – CALABARZON',
                'MIMAROPA Region',
                'Region V – Bicol Region',
                'Region VI – Western Visayas',
                'Region VII – Central Visayas',
                'Region VIII – Eastern Visayas',
                'Region IX – Zamboanga Peninsula',
                'Region X – Northern Mindanao',
                'Region XI – Davao Region',
                'Region XII – SOCCSKSARGEN',
                'Region XIII – Caraga',
                'NCR – National Capital Region',
                'CAR – Cordillera Administrative Region',
                'BARMM – Bangsamoro Autonomous Region in Muslim Mindanao',
            ]);
            $table->enum('client_type', ['Citizen', 'Business', 'Government']);
            $table->string('choice'); // Inquiries or Services
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
