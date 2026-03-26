<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class enteconformador extends Model
{ use HasFactory;
    public $timestamps = false;
    public $primaryKey = 'NIS';

    protected $table = "tbl_enteconformador";
    protected $fillable = ['NIS', 'FK_Tdoc','NumeroDoc','Nombres','Apellidos',
        'Direccion','CorreoInstitucional', 'FK_nis_rol', 'Contrasena'
];
    //
}
