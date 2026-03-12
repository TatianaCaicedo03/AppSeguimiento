<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aprendices extends Model {

    protected $table = "tbl_aprendices";

    protected $primaryKey = "NIS";

    public $timestamps = false;
    public $incrementing = true;

    protected $fillable = ['Tdoc','NumeroDoc', 'Nombres', 'apellidos',
        'Direccion','correoInstitucional','correoPeronal', 'telefono', 'sexo',
        'fechaNac', 'nis_rol', 'Contrasena'
    ];

}
