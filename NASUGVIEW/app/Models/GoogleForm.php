<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleForm extends Model
{
    protected $primaryKey = 'google_form_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'signup_id',
        'form_id',
        'title',
        'edit_url',
        'responder_url',
    ];

    public function signup()
    {
        return $this->belongsTo(\App\Models\Signup::class, 'signup_id', 'signup_id');
    }
}
