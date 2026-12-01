<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('itinerary_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('itinerary_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('day_number');
            $table->date('visit_date');
            $table->string('activity')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('estimated_cost_npr', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['itinerary_id', 'day_number', 'destination_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('itinerary_items'); }
};
