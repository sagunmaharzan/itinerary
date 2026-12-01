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
    Schema::create('destinations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('name');
        $table->string('location');
        $table->string('image')->nullable();
        $table->text('description');
        $table->decimal('estimated_cost', 10, 2)->default(0);
        $table->string('best_time')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
