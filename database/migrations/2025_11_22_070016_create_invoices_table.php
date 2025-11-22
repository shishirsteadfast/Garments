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
        Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('purchase_order_id')->unique()->constrained()->cascadeOnDelete();
    $table->string('invoice_number')->unique();
    $table->date('invoice_date');
    $table->decimal('agent_commission_percent', 5, 2);
    $table->decimal('agent_commission_amount', 12, 2);
    $table->decimal('hst_percent', 5, 2);
    $table->decimal('hst_amount', 12, 2);
    $table->decimal('net_amount', 12, 2);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
