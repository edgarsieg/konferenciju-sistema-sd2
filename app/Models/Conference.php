<?php

namespace App\Models;

use Database\Factories\ConferenceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['title', 'description', 'speakers', 'date', 'time', 'address'])]
class Conference extends Model
{
    /** @use HasFactory<ConferenceFactory> */
    use HasFactory;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'users_conferences');
    }

    public function hasPassed(): bool
    {
        return $this->date < now()->toDateString();
    }

    public function displayTime(): string
    {
        return substr($this->time, 0, 5);
    }
}
