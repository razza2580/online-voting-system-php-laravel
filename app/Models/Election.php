<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'position',
        'start_time',
        'end_time',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    // public function eligibility()
    // {
    //     return $this->hasMany(ElectionEligibility::class);
    // }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    
    public function voters()
    {
        return $this->hasManyThrough(User::class, Vote::class, 'election_id', 'id', 'id', 'user_id');
    }


    public function getStatusAttribute(): string
    {
        $rawStartTime = $this->getRawOriginal('start_time');
        $rawEndTime = $this->getRawOriginal('end_time');

        if (is_null($rawStartTime) || is_null($rawEndTime)) {
            return 'Unknown'; // Or any appropriate default status
        }

        // Get the current time in UTC for consistent comparison
        $now = Carbon::now()->utc();
        $localTimezone = 'Asia/Kathmandu';

        $startTime = Carbon::parse($rawStartTime, $localTimezone)->utc();
        $endTime = Carbon::parse($rawEndTime, $localTimezone)->utc();

        if ($now->lessThan($startTime)) {
            return 'Upcoming';
        } elseif ($now->greaterThanOrEqualTo($startTime) && $now->lessThanOrEqualTo($endTime)) {
            return 'Active';
        } else {
            return 'Completed';
        }
    }

    public function scopeUpcoming($query)
    {
        $now = Carbon::now()->utc();
        return $query->where('start_time', '>', $now);
    }

    public function scopeActive($query): \Illuminate\Database\Eloquent\Builder
    {
        $now = Carbon::now('Asia/Kathmandu');

        return $query->whereNotNull('start_time')
                    ->whereNotNull('end_time')
                    ->where('start_time', '<=', $now)
                    ->where('end_time', '>=', $now);
    }

    public function scopeCompleted($query)
    {
        $now = Carbon::now()->utc();
        return $query->where('end_time', '<', $now);
    }


    public function faculties(): BelongsToMany
    {
        return $this->belongsToMany(Faculty::class, 'election_faculty', 'election_id', 'faculty_id');
    }

    /**
     * The courses that are eligible for this election.
     */
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'election_course', 'election_id', 'course_id');
    }

    /**
     * The semesters that are eligible for this election.
     */
    public function semesters(): BelongsToMany
    {
        return $this->belongsToMany(Semester::class, 'election_semester', 'election_id', 'semester_id');
    }

    public function canUserVote(User $user): bool
    {
        $facultyMatch = $user->faculty_id !== null && $this->faculties()->where('faculty_id', $user->faculty_id)->exists();
        $courseMatch = $user->course_id !== null && $this->courses()->where('course_id', $user->course_id)->exists();
        $semesterMatch = $user->semester_id !== null && $this->semesters()->where('semester_id', $user->semester_id)->exists();

        return $facultyMatch && $courseMatch && $semesterMatch;
    }

    
    public function hasUserVoted(User $user): bool
    {
        return $this->votes()->where('user_id', $user->id)->exists();
    }



}

