<?php

namespace App\Livewire\App\Election;

use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    public ?string $search = null;

    public $modalOpen = false;
    public $selectedElectionId;

    public $selectedElection = null; // To hold the selected election details

    public function mount()
    {
        $this->selectedElectionId = null; // Initialize the selected election ID
    }
    public function render()
    {
        $query = \App\Models\Election::query()
            ->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('position', 'like', '%' . $this->search . '%');
            });
        }
        $elections = $query->paginate(10);
        return view('livewire.app.election.index', [
            'elections' => $elections,
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal($electionId)
    {
        $this->selectedElectionId = $electionId;
        $this->modalOpen = true;
        $this->selectedElection = \App\Models\Election::find($electionId);
    }

    public function closeModal()
    {
        $this->modalOpen = false;
        $this->selectedElectionId = null;
        $this->selectedElection = null; // Reset the selected election details
    }
}
