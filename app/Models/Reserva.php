<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $espacio_id
 * @property Carbon $fecha
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property int $personas
 * @property string|null $observacion
 * @property string $estado
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 * @property-read Espacio $espacio
 */
class Reserva extends Model
{
    protected $fillable = [
        'user_id',
        'espacio_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'personas',
        'observacion',
        'estado',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Espacio, $this>
     */
    public function espacio(): BelongsTo
    {
        return $this->belongsTo(Espacio::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'personas' => 'integer',
        ];
    }
}
