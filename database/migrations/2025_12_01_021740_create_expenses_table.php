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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            // Month: Example 2025-01
            $table->string('month');

            // Utility Bills
            $table->integer('gas')->default(0);
            $table->integer('water')->default(0);
            $table->integer('wifi')->default(0);
            $table->integer('electricity')->default(0);

            // Maintenance & Operations
            $table->integer('maintenance')->default(0);
            $table->integer('furniture_repair')->default(0);
            $table->integer('laundry_expense')->default(0);
            $table->integer('service_charges')->default(0); 
            $table->integer('housekeeping_items')->default(0);

            // Staff Costs
            $table->integer('salaries')->default(0);
            $table->integer('staff_bonus')->default(0);
            $table->integer('security_expense')->default(0);

            // Business / Admin
            $table->integer('marketing_expense')->default(0);
            $table->integer('taxes')->default(0);

            // Anything extra
            $table->integer('other')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
