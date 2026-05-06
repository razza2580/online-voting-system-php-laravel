<div wire:poll.500 class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28">
    <h2 class="text-xl font-bold mb-4">Voting Now</h2>

    @if ($election)
        <div class="mt-4">
            <h3 class="text-lg font-semibold text-gray-700">{{ $election->title }}</h3>
            <p class="text-gray-600 text-sm"><b>Position: </b> {{ $election->position }}</p>
            <p class="text-gray-600 text-sm"><b>From: </b> {{ $election->start_time->format('M d, Y') }} - <b>To: </b>{{ $election->end_time->format('M d, Y') }}</p>
        </div>

        <div class="mt-4 space-y-4">
            @foreach ($election->candidates as $candidate)
                <div class="p-4 border border-gray-200 rounded flex justify-between items-center gap-4">
                    <div class="flex flex-col space-y-2">
                        <p class="text-gray-800 font-semibold">{{ $candidate->user->name }}</p>
                        <p class="text-gray-600 text-sm">{{ $candidate->user->email }}</p>
                        <p class="text-gray-600 text-sm">{{ $candidate->user->faculty->name}} | ({{ $candidate->user->semester->name }}) - {{ $candidate->user->course->name }}</p>
                    </div>
                    @if ($election->canUserVote(auth()->user()))
                       <div class="mt-4">
                            @if ($election->canUserVote(auth()->user()) && !$userVotedCandidateId)
                                <button wire:click="voteNow({{ $candidate->id }})" class="inline-flex whitespace-nowrap items-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                                    Vote Now
                                </button>
                            @elseif ($userVotedCandidateId)
                                @if ($candidate->id === $userVotedCandidateId)
                                    <button disabled class="inline-flex whitespace-nowrap items-center px-4 py-2 text-sm font-semibold text-white bg-green-600 rounded cursor-not-allowed">
                                        Voted
                                    </button>
                                @else
                                    <button disabled class="inline-flex whitespace-nowrap items-center px-4 py-2 text-sm font-semibold text-gray-400 bg-gray-200 rounded cursor-not-allowed">
                                        Vote Now
                                    </button>
                                @endif
                            @else
                                <button disabled class="inline-flex whitespace-nowrap items-center px-4 py-2 text-sm font-semibold text-gray-400 bg-gray-200 rounded cursor-not-allowed">
                                    Vote Now
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>


        @if ($election->hasUserVoted(auth()->user()))
            <div class="mt-4 flex items-center gap-2 p-2 bg-blue-100 rounded">
                <x-heroicon-o-information-circle class="w-6 h-6 text-blue-600" />
                <p class="text-green-600 font-semibold">You have already voted in this election.</p>
            </div>
        @endif
    @else
        <div class="mt-4">
            <p class="text-gray-600">No active election found.</p>
        </div>
    @endif
</div>

