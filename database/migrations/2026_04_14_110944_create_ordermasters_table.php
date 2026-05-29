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
        Schema::create('ordermasters', function (Blueprint $table) {
            $table->increments('order_id');

            $table->date('order_date')->nullable();

            // IMPORTANT: default value for stepper
            $table->string('order_status')->default('pending');

            $table->integer('user_id')->default(1);

            $table->decimal('total_amount', 10, 2);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordermasters');
    }
};
