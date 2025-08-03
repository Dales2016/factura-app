<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->string('producto');
            $table->integer('cantidad');
            $table->decimal('precio', 8, 2);
            $table->decimal('iva', 5, 2);
            $table->decimal('subtotal', 8, 2);
            $table->decimal('monto_iva', 8, 2);
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};