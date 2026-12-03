<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int $user_id
 * @property int $espacio_id
 * @property Carbon $fecha
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property string|null $tarifa_hora
 * @property-read Pago|null $pago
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
    public const ACTIVAS = ['Pendiente', 'Confirmada'];

    protected $fillable = [
        'tarifa_hora',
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
        return $this->belongsTo(Espacio::class)->withTrashed();
    }

    /** @return HasOne<Pago, $this> */
    public function pago(): HasOne
    {
        return $this->hasOne(Pago::class);
    }

    public function esFutura(): bool
    {
        return $this->fecha->copy()->setTimeFromTimeString($this->hora_inicio)->isFuture();
    }

    public function esCancelable(): bool
    {
        return $this->esFutura() && in_array($this->estado, self::ACTIVAS, true);
    }

    public function importeCentimos(): int
    {
        $inicio = $this->fecha->copy()->setTimeFromTimeString($this->hora_inicio);
        $fin = $this->fecha->copy()->setTimeFromTimeString($this->hora_fin);
        $centimosHora = (int) round((float) $this->tarifa_hora * 100);

        return (int) round($centimosHora * $inicio->diffInMinutes($fin) / 60);
    }

    // La transacción de escritura debe estar abierta antes de consultar la agenda.
    public function validarHorario(Espacio $espacio): void
    {
        if ($espacio->trashed() || $espacio->estado !== 'Disponible') {
            throw ValidationException::withMessages(['espacio' => 'El espacio seleccionado no está disponible.']);
        }
        if (! $this->esFutura()) {
            throw ValidationException::withMessages(['hora_inicio' => 'Selecciona un horario futuro.']);
        }
        if ($this->personas > $espacio->capacidad) {
            throw ValidationException::withMessages(['personas' => "La capacidad máxima es de {$espacio->capacidad} personas."]);
        }
        $inicio = substr($this->hora_inicio, 0, 5);
        $fin = substr($this->hora_fin, 0, 5);
        if ($inicio < substr($espacio->hora_apertura, 0, 5) || $fin > substr($espacio->hora_cierre, 0, 5)) {
            throw ValidationException::withMessages(['hora_inicio' => 'El horario solicitado está fuera del horario de atención.']);
        }

        $ocupadas = self::where('espacio_id', $espacio->id)
            ->whereDate('fecha', $this->fecha->toDateString())
            ->whereIn('estado', self::ACTIVAS)
            ->whereRaw('time(hora_inicio) < time(?) AND time(hora_fin) > time(?)', [$fin, $inicio]);
        if ($this->exists) {
            $ocupadas->whereKeyNot($this->id);
        }
        if ($ocupadas->exists()) {
            throw ValidationException::withMessages(['hora_inicio' => 'El espacio ya tiene una reserva en ese horario.']);
        }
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
