<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    // ✅ Point to the correct table
    protected $table = 'forms';   // <— change from 'form' or add this line

    protected $primaryKey = 'form_id';
    public $timestamps = false;   // keep false if you don't auto-manage timestamps

    protected $fillable = ['title', 'description'];

    protected $casts = [
        'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'form_id', 'form_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'form_id', 'form_id');
    }
}
