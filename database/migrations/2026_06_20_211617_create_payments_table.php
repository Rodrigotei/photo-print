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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('cakto_payment_id')->nullable()->unique();
            $table->string('product_id')->nullable();
            $table->string('cakto_ref_id')->nullable();
            $table->string('payment_method', 20)->default('pix');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('status')->default('pending_payment');
            $table->text('pix_code')->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
