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
        Schema::create('po_breakdowns', function (Blueprint $table) {
    $table->id();
    $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
    $table->string('color_aop');
    $table->decimal('price_per_pc', 10, 3)->default(0);
    $table->json('size_quantities'); // {"S":75,"M":150,"L":150,"XL":150,"XXL":75}
    $table->integer('total_per_color')->default(0);
    $table->json('images')->nullable(); // ["aop/1.jpg","aop/2.jpg"]
    $table->json('custom_sizes')->nullable();  // ["S","M","L","XL"]
        $table->json('custom_ratios')->nullable(); // [1,2,2,1] — ঐচ্ছিক
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('po_breakdowns');
    }
};
