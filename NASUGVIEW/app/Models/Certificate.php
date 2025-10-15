<?php
// app/Models/Certificate.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $table = 'certificate';
    protected $primaryKey = 'certificate_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'signup_id',
        'title_main','title_sub','presented','issue_date',
        'color','gold','border','font',
        'logo_left','logo_right',
        'signatories_json', // <— NEW
        // legacy fields (kept but unused by new UI)
        'sig1_img','sig1_name','sig1_title',
        'sig2_img','sig2_name','sig2_title',
        'pdf_path',
    ];

    protected $casts = [
        'signatories_json' => 'array',
    ];

    public function signup()
    {
        return $this->belongsTo(\App\Models\Signup::class, 'signup_id', 'signup_id');
    }
}
