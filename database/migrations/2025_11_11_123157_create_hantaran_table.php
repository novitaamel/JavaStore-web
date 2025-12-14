<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hantaran', function (Blueprint $table) {
            $table->id(); 
            $table->string('name', 150);
            $table->text('description');
            $table->decimal('price', 10, 2); 
            $table->integer('stock'); 
            $table->string('image', 255); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hantaran');
    }
};

