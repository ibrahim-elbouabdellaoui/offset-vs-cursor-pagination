<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class User extends Model
{
    protected $fillable = [
        'nom',
        'age',
        'email',
        'phone',
        'adresse'
    ] ;
    

}
