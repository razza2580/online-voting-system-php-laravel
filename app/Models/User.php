<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'student_id',
        'password',
        'otp',
        'otp_expires_at',
        'email_verified_at',
        'role',
        'faculty_id',
        'course_id',
        'semester_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    protected static function booted()
    {
        static::saving(function (User $user) {
            // Reset related IDs to null by default if no match is found or conditions aren't met
            $user->faculty_id = null;
            $user->course_id = null;
            $user->semester_id = null;

            // Only proceed if the user has an email and student_id
            if ($user->email && $user->student_id) {
                // Find a matching entry in the VoterList
                $voterEntry = VoterList::where('email', $user->email)
                    ->where('student_id', $user->student_id)
                    ->first();

                if ($voterEntry) {
                    // If a match is found, assign all relevant IDs from the voter list
                    $user->faculty_id = $voterEntry->faculty_id;
                    $user->course_id = $voterEntry->course_id;
                    $user->semester_id = $voterEntry->semester_id;
                }
                // If no match, faculty_id, course_id, semester_id will remain null as set above.
            }
        });
    }

    public function candidate()
    {
        return $this->hasOne(Candidate::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin' || $this->role === 'moderator';
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->role === 'admin' || $this->role === 'moderator';
    }
}
