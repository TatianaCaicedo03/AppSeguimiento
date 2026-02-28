<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aprendices extends Model
{ use HasFactory;
    protected $table = "tbl_aprendices";
    protected $fillable = ['NIS','Tdoc','NumeroDoc', 'Nombres', 'apellidos',
        'Direccion','correoInstitucional','correoPeronal', 'telefono', 'sexo',
        'fechaNac',
    ];
    //
}
