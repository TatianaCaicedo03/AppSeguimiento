<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use mysql_xdevapi\Table;
class eps extends Model

{ use HasFactory;
    public $timestamps = false;
    protected $table = "tbl_eps";
    protected $fillable = ['NIS','Numdoc','Denominacion','Observaciones'];
}
