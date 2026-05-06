<?php

namespace App\Livewire\App\Vote;

use App\Models\Election;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        // First, get a page of active elections that the user is part of
        $elections = Election::query()
            ->active()
            ->paginate(5);


        // Then, filter only those where user can vote
        $filteredElections = $elections->filter(function ($election) {
            return $election->canUserVote(auth()->user());
        });

        return view('livewire.app.vote.index', [
            'elections' => $filteredElections,
        ]);
    }
}
