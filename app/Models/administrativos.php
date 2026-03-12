<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class administrativos extends Model
{ use HasFactory;
    public $timestamps = false;
    public $primaryKey = 'NIS';


    protected $table='tblroles_administrativos';
    protected $fillable=['NIS','Descripcion'];
}
