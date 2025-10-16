<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    // Ensure all attributes are visible in API responses
    protected $hidden = [];
    use HasFactory;

    protected $table = 'events';
    protected $primaryKey = 'event_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'signup_id',
        'certificate_id',  // Added the certificate_id
        'title',
        'category',
        'mode',
        'venue',
        'meeting_link',
        'start_at',
        'end_at',
        'resource_speaker',
        'target_audience',
        'budget',
        'funding_source',
        'description',
        'event_code',
        'status',  // Make sure status is mass-assignable
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'budget' => 'decimal:2',
    ];

    // Helper method to get the event's status based on its start and end dates
    public function getStatusAttribute()
    {
        $now = Carbon::now();

        if ($now->lt($this->start_at)) {
            return 'Implementation';  // Event is scheduled for the future
        }

        if ($now->between($this->start_at, $this->end_at)) {
            return 'Ongoing';  // Event is currently happening
        }

        return 'Implemented';  // Event has passed
    }

    // Optional relationship (no FK constraint required in DB)
    public function signup()
    {
        return $this->belongsTo(Signup::class, 'signup_id', 'signup_id');
    }

    // Add the relationship with the Certificate model
    public function certificate()
    {
        return $this->belongsTo(Certificate::class, 'certificate_id', 'certificate_id');
    }
}
