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
        Schema::create('purchase_orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('buyer_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
    $table->string('po_number')->unique();
    $table->date('po_date');
    $table->string('style_no');
    $table->text('description');
    $table->text('fabric_details')->nullable();
    $table->string('season')->nullable();
    $table->date('shipment_date')->nullable();
    $table->text('packing_instruction')->nullable();
    $table->integer('total_pcs')->default(0);
    $table->decimal('total_dz', 10, 2)->default(0);
    $table->decimal('price_per_pc', 10, 3)->default(0);
    $table->decimal('total_amount', 12, 2)->default(0);
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
