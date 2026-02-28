<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;

class regionales extends Model
{
    protected $primaryKey = 'NIS';
    use HasFactory;
    public $timestamps = false;
    protected $table = 'tbl_regionales';
    protected $fillable = [
        'NIS','codigo', 'Denominacion' ,'Observaciones','cli_anexo_camara'

    ];

}
