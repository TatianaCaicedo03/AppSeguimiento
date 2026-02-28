<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class instructor extends Model
{ use HasFactory;
    protected $table = 'tbl_instructor';
    protected $fillable = ['NIS','Tdoc','NumeroDoc','Nombres','apellidos','Direccion','correoInstitucional',
        'correoPeronal','telefono','sexo','fechaNac'];
    //
}
