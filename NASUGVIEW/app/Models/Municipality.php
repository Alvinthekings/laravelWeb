<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipality extends Model
{
    // ⚠️ Ito ang madalas mali. Siguruhing tumutugma sa screenshot mo.
    protected $table = 'table_municipality';   // HINDI 'municipality'
    protected $primaryKey = 'municipality_id';
    public $timestamps = false;

    protected $fillable = ['municipality_name', 'province_id'];

    // default page size kapag walang number sa paginate()
    protected $perPage = 6;
}
