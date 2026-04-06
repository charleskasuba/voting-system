<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Election extends Model
{
    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'status', 'is_public', 'access_code'];
    protected $casts = ['start_date' => 'datetime', 'end_date' => 'datetime', 'is_public' => 'boolean'];

    public function positions(): HasMany
    {
        return $this->hasMany(Position::class)->orderBy('display_order');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function getIsActiveAttribute()
    {
        $now = now();
        return $this->status === 'active' && $now->between($this->start_date, $this->end_date);
    }

    public function getTotalVotesAttribute()
    {
        return $this->votes()->count();
    }
}

class Position extends Model
{
    protected $fillable = ['election_id', 'name', 'max_candidates', 'display_order'];

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }
}

class Candidate extends Model
{
    protected $fillable = ['position_id', 'user_id', 'bio', 'manifesto', 'votes_count'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }
}

class Vote extends Model
{
    protected $fillable = ['user_id', 'candidate_id', 'election_id', 'position_id', 'ip_address', 'device_info'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }
}

class VoterRegistration extends Model
{
    protected $fillable = ['election_id', 'user_id', 'has_voted'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }
}
