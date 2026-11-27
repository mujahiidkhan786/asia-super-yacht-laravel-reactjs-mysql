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
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('displayedDescription')->nullable();
            $table->text('exteriorDesignDescription')->nullable();
            $table->text('amenitiesDescription')->nullable();
            $table->text('interiorDesignDescription')->nullable();
            $table->text('toysAndTendersDescription')->nullable();
            $table->text('imageURL')->nullable();
            
            $table->string('price')->nullable(); // Price should not be negative
            $table->string('currency_type')->nullable();
            $table->unsignedInteger('guests')->nullable(); // Capacity should not be negative
            $table->unsignedInteger('cabins')->nullable(); // Picture spots should not be negative
            $table->unsignedInteger('crew')->nullable(); // Bedrooms should not be negative
            $table->unsignedInteger('year')->nullable();

            $table->string('length')->nullable(); // Length, e.g., "80m / 262ft"
            $table->string('beam')->nullable();   // Beam, e.g., "14.2m / 47ft"
            $table->string('draft')->nullable();  // Draft, e.g., "3.9m / 13ft"
            $table->string('cruisingSpeed')->nullable();  // Cruising speed, e.g., "14 Knots"
            $table->string('builder')->nullable();  // Builder, e.g., "Oceanco"
            $table->string('navalArchitect')->nullable(); // Naval architect, e.g., "Oceanco"
            $table->string('exteriorDesigner')->nullable(); // Exterior designer, e.g., "Nuvolari & Lenard"
            $table->string('interiorDesigner')->nullable(); // Interior designer, e.g., "Alberto Pinto"
            $table->string('hullMaterial')->nullable(); // Hull material, e.g., "Steel"
            $table->string('superstructureMaterial')->nullable(); // Superstructure material, e.g., "Aluminium"
            $table->unsignedInteger('grossTonnage')->nullable(); // Gross tonnage, e.g., "2310"
            $table->string('deckMaterial')->nullable(); // Deck material, e.g., "Teak"            
            $table->integer('hotProduct')->default(0);
            $table->timestamps();

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
