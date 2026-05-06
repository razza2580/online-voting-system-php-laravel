<?php

namespace App\Livewire\App;

use Livewire\Component;

use App\Models\VoterList as VoterListModel;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class VoterList extends Component
{
    use WithPagination;
    public ?string $search = null;


    public function render()
    {
        $query = VoterListModel::query()
            ->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('student_id', 'like', '%' . $this->search . '%')
                    ->orWhere('faculty', 'like', '%' . $this->search . '%')
                    ->orWhere('semester', 'like', '%' . $this->search . '%')
                    ->orWhere('course', 'like', '%' . $this->search . '%');
            });
        }

        $voterList = $query->paginate(15);

        return view('livewire.app.voter-list', [
            'voterList' => $voterList,
        ]);
    }

    public function updating($propertyName)
    {
        if ($propertyName === 'search') {
            $this->resetPage();
        }
    }


    public function updatingSearch()
    {
        $this->resetPage();
    }
}
