<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('position');
            $table->string('email')->unique();
            $table->string('number');
            $table->timestamps();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->id('product_id');
            $table->string('product_name');
            $table->string('serial_number')->unique();
            $table->date('expiry_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('employees');
    }
};
