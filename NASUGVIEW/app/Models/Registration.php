<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
	use HasFactory;

	protected $table = 'registrations';
	protected $primaryKey = 'id';
	public $incrementing = true;
	protected $keyType = 'int';

	protected $fillable = [
		'event_id',
		'email',
		'complete_name',
		'invited_by',
		'sex',
		'age',
		'social_classification',
		'is_ofw',
		'residence',
		'business_name',
		'business_address',
		'position',
		'position_other',
		'contact_number',
		'ecommerce',
		'ecommerce_other',
		'question',
	];

	protected $casts = [
		'ecommerce' => 'array',
		'is_ofw' => 'boolean',
		'age' => 'integer',
	];
}
