<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoArticulo extends Model
{
    protected $table = 'tipo_articulo';
    protected $primaryKey = 'id_tipoarticulo';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id_tipoarticulo', 'descripcion_articulo'];
}
