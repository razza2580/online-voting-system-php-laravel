<?php

namespace App\Livewire\App\Result;

use App\Models\Election;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getResultsProperty()
    {
        return Election::query()
            ->where('title', 'LIKE', "%{$this->search}%")
            ->orWhere('position', 'LIKE', "%{$this->search}%")
            ->with(['candidates' => function ($query) {
                $query->withCount('votes');
            }])
            ->paginate(5);
    }

    public function render()
{
    $results = $this->results;

    // For each election, find the candidate(s) with the most votes
    $topCandidatesByElection = $results->getCollection()->mapWithKeys(function ($election) {
        $maxVotes = $election->candidates->max('votes_count');
        $topCandidates = $election->candidates->filter(function ($candidate) use ($maxVotes) {
            return $candidate->votes_count === $maxVotes;
        });
        return [$election->id => $topCandidates];
    });

    return view('livewire.app.result.index', [
        'results' => $results,
        'topCandidatesByElection' => $topCandidatesByElection,
    ]);
}
}