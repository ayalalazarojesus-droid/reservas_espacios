<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('espacios', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('reservas', function (Blueprint $table) {
            $table->decimal('tarifa_hora', 8, 2)->nullable();
            $table->index(['espacio_id', 'estado', 'fecha']);
        });

        // Para reservas anteriores solo se conoce la tarifa vigente al migrar.
        DB::statement('UPDATE reservas SET tarifa_hora = (SELECT tarifa FROM espacios WHERE espacios.id = reservas.espacio_id)');

        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->unique()->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('importe_centimos');
            $table->string('estado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropIndex(['espacio_id', 'estado', 'fecha']);
            $table->dropColumn('tarifa_hora');
        });
        Schema::table('espacios', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
