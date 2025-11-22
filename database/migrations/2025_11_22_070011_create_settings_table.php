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
        Schema::create('settings', function (Blueprint $table) {
    $table->id();
    $table->string('company_name');
    $table->text('company_address');
    $table->string('company_logo')->nullable();
    $table->text('bank_details')->nullable();
    $table->string('beneficiary_name')->nullable();
    $table->decimal('default_agent_commission', 5, 2)->default(5.00);
    $table->decimal('default_hst', 5, 2)->default(13.00);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
