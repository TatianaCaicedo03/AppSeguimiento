<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class fichascaracterzacion extends Model
{ use HasFactory;
    protected $table = "tbl_fichascaracterzacion";
    public $timestamps = false;
    protected $fillable =['NIS','Denominacion','Direccion','Codigo','Cupo',
    'FechaInicio','FechaFin','Observaciones'

];
    //
}
