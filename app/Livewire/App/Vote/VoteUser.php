<?php

namespace App\Livewire\App\Vote;

use Livewire\Component;
use App\Models\User;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;

class VoteUser extends Component
{
    public $electionId;
    public $election;
    public $userVotedCandidateId = null;

    public function mount($id)
    {
        $this->electionId = $id;
        $this->election = Election::with('candidates.user')->find($id);

        if ($this->election) {
            $vote = Vote::where('election_id', $id)
                        ->where('user_id', Auth::id())
                        ->first();

            $this->userVotedCandidateId = $vote ? $vote->candidate_id : null;
        } else {
            session()->flash('error', 'Election not found.');
            redirect()->route('vote.index')->send();
        }
    }

    public function voteNow($candidateId)
    {
        if (!$this->election) {
            $this->dispatch('showAlert', [
                'type' => 'danger',
                'message' => 'Election not found.'
            ]);
            return;
        }

        if (!$this->election->canUserVote(auth()->user())) {
            $this->dispatch('showAlert', [
                'type' => 'danger',
                'message' => 'You are not eligible to vote in this election.'
            ]);
            return;
        }

        $alreadyVoted = \App\Models\Vote::where('election_id', $this->electionId)
                        ->where('user_id', auth()->id())
                        ->exists();

        if ($alreadyVoted) {
            $this->dispatch('showAlert', [
                'type' => 'danger',
                'message' => 'You have already voted.'
            ]);
            return;
        }

        // Record the vote
        \App\Models\Vote::create([
            'user_id' => auth()->id(),
            'election_id' => $this->electionId,
            'candidate_id' => $this->election->candidates()->where('id', $candidateId)->first()->id,
            'voted_at' => now(),

            // Add more fields if necessary
        ]);

        $this->dispatch('showAlert', [
            'type' => 'success',
            'message' => 'Your vote has been recorded!'
        ]);
    }


    public function render()
    {
        $election = \App\Models\Election::find($this->electionId);
        
        return view('livewire.app.vote.vote-user');
    }
}
