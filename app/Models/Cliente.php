<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'documento';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = [
        'documento', 'cod_tipo_documento', 'nombres', 'apellidos',
        'direccion', 'cod_ciudad', 'telefono',
    ];

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'cod_ciudad', 'codigo_ciudad');
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'cod_cliente', 'documento');
    }
}
