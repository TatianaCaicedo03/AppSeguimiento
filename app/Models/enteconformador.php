<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class enteconformador extends Model
{ use HasFactory;
    protected $table = "tbl_enteconformador";
    protected $fillable = ['NIS', 'Tdoc','NumeroDoc','Nombres','Apellidos',
        'Direccion','CorreoInstitucional'
];
    public $timestamps = false;
    //
}
