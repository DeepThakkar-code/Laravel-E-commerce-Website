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
        Schema::create('adminproducts', function (Blueprint $table) {
            $table->increments('product_id');
            $table->string('product_name');
            $table->decimal('product_price',10,2);
            $table->text('product_description');
            $table->integer('category_id');
            $table->string('product_image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adminproducts');
    }
};
