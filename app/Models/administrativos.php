<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class administrativos extends Model
{ use HasFactory;
    protected $table='tbl_administrativos';
    protected $fillable=['NIS','Descripcion'];
}
