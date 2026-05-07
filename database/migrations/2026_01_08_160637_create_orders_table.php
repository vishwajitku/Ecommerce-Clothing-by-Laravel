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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            //address
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('country');
            $table->string('state');
            $table->string('city');
            $table->string('address1');
            $table->string('address2')->nullable();
            $table->string('pincode');
            $table->text('notes')->nullable();

            //amount
            $table->decimal('subtotal' , 10 , 2);
            $table->decimal('discount' , 10 , 2)->default(0);
            $table->decimal('shipping' , 10 , 2)->default(0);
            $table->decimal('total' , 10 , 2);


            //payment
            $table->string('payment_method');
            $table->string('payment_status')->default('pending');

            //order status
            $table->string('status')->default('pending');
            
            // stripe session it for webhook
            $table->string('stripe_session_id')->nullable();

            // order-number 
            $table->string('order_number');
           
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
