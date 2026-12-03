<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $importe_centimos
 * @property string $estado
 */
class Pago extends Model
{
    protected $table = 'pagos';

    protected $fillable = ['importe_centimos', 'estado'];

    /** @return BelongsTo<Reserva, $this> */
    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }
}
