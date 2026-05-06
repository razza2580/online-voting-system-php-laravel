<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB; // Or use your Eloquent Model

class VoterMatch implements ValidationRule
{
    protected $email;
    protected $studentId;

    public function __construct($email, $studentId)
    {
        $this->email = $email;
        $this->studentId = $studentId;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $voter = DB::table('voter_lists')
            ->whereRaw('LOWER(email) = ? AND LOWER(name) = ? AND LOWER(student_id) = ?', [
                strtolower($this->email),
                strtolower($value),
                strtolower($this->studentId)
            ])->first();

        if (!$voter) {
            $fail('The name, email, and student ID do not match with any row in our voter list.');
        }
    }
}