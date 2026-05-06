{{-- filepath: c:\Users\Mi_Notebook\Downloads\NEW\resources\views\livewire\app\result\index.blade.php --}}
<div wire:poll.5000 class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28">
    <h2 class="text-2xl font-bold mb-4">
        Election Results
    </h2>

    {{-- Live Search Input --}}
    <div class="mb-6 flex justify-end">
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search by title or position..."
            class="max-w-[280px] w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />
    </div>

    {{-- Election Cards with Top Candidates --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($results as $election)
            <div class="block p-6 bg-white rounded-lg shadow border border-gray-200 hover:shadow-lg transition">
                <h3 class="text-xl font-semibold">{{ $election->title }}</h3>
                <p class="mt-2">
                    {{ $election->description }}
                </p>
                @php
                    $topCandidates = $topCandidatesByElection[$election->id] ?? collect();
                @endphp
                @if($topCandidates->count())
                    <div class="mt-4 p-3 bg-gradient-to-r from-green-100 to-blue-100 rounded">
                        <h4 class="font-bold text-green-900 mb-2">
                            🏆 Top Candidate{{ $topCandidates->count() > 1 ? 's (Draw)' : '' }}
                        </h4>
                        <div class="flex flex-wrap gap-4">
                            @foreach($topCandidates as $candidate)
                                <div class="bg-white rounded p-3 flex-1 min-w-[180px]">
                                    <div class="font-semibold text-gray-700 text-lg capitalize">{{ $candidate->user->name }}</div>
                                    @if(!empty($candidate->email))
                                        <div class="text-gray-600 text-sm mt-1">
                                            Email: {{ $candidate->email }}
                                        </div>
                                    @endif
                                    {{-- Add more fields as needed --}}
                                    <div class="text-green-700 font-bold mt-2">
                                        Votes: {{ $candidate->votes_count }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>