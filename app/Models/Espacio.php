<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nombre
 * @property string $tipo
 * @property int $capacidad
 * @property string $ubicacion
 * @property string $tarifa
 * @property string $estado
 * @property string $hora_apertura
 * @property string $hora_cierre
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Reserva> $reservas
 */
class Espacio extends Model
{
    use SoftDeletes;

    public const TIPOS = ['Sala de estudio', 'Sala de reuniones', 'Laboratorio', 'Coworking', 'Aula'];

    protected $fillable = [
        'nombre',
        'tipo',
        'capacidad',
        'ubicacion',
        'tarifa',
        'estado',
        'hora_apertura',
        'hora_cierre',
    ];

    /**
     * @return HasMany<Reserva, $this>
     */
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacidad' => 'integer',
            'tarifa' => 'decimal:2',
        ];
    }
}
