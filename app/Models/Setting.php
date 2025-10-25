<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = "setting";
    protected $primary_key = "id";

    protected $fillable = [
                        'image',
                        'smtp_host',
                        'username',
                        'password',
                        'enc_type',
                        'port',
                        'email',
                        'phone1',
                        'phone2',
                        'address',


    ];
}
