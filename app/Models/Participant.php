<?php

namespace App\Models;

use App\Enums\RegistrationStatus;
use Database\Factories\ParticipantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Participant extends Model
{
    /** @use HasFactory<ParticipantFactory> */
    use HasFactory;

    protected $fillable = [
        'registration_code',
        'event_id',
        'name',
        'email',
        'phone',
        'institution',
        'registration_status',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'registration_status' => RegistrationStatus::class,
            'registered_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function getRouteKeyName(): string
    {
        return 'registration_code';
    }
}
