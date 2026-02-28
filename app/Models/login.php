<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class login extends Model
{
    protected $primaryKey = 'NIS';
    use HasFactory;
    public $timestamps = false;
    protected $table = 'tbl_regionales';
    protected $fillable = [
        'NIS','codigo', 'Denominacion' ,'Observaciones'

    ];
}
