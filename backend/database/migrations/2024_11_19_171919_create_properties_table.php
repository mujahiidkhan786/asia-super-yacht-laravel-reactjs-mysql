<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->integer('year_built')->nullable();
            $table->integer('living_area_sqft')->nullable();
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('no_of_units')->nullable();
            $table->date('last_sale_date')->nullable();
            $table->boolean('property_vacant')->default(false);
            $table->boolean('mail_vacant')->default(false);
            $table->string('owner_name')->nullable();
            $table->string('apn')->nullable();
            $table->string('owner_type')->nullable();
            $table->string('ownership_length')->nullable();
            $table->boolean('owner_occupied')->default(false);
            $table->boolean('skiped_traced')->default(false);
            $table->boolean('opt_out')->default(false);
            $table->string('estimated_rent')->nullable();
            $table->timestamp('updated_on')->nullable();
            $table->integer('capacity')->nullable();
            $table->text('address')->nullable();
            $table->string('estimated_value')->nullable();
            $table->string('confidence_score')->nullable();
            $table->string('estimated_equity')->nullable();
            $table->text('imageURL');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
