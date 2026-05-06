<div wire:poll.500 class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28">
    <h2 class="text-xl font-bold mb-2">Voter Now</h2>
    <p class="text-gray-600 mb-4">You can cast your vote to any of the election below.</p>
    <div class="mt-4">
        @if ($elections->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach ($elections as $election)
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ $election->title }}
                            </h3>
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-sm font-medium bg-green-100 text-green-800">
                                    {{ ucfirst(strtolower($election->status)) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <span class="text-gray-600 text-sm"><b>From: </b> {{ $election->start_time->format('M d, Y') }} - <b>To: </b>{{ $election->end_time->format('M d, Y') }}</span>
                        </div>
                        <p class="mt-2 text-gray-600">
                            {{ $election->description }}
                        </p>
                        <div class="mt-4">
                            <span class="text-gray-600 text-sm">Number of Candidates: {{ $election->candidates()->count() }}</span>
                        </div>
                    @if ($election->candidates()->count() > 0)
                        <div class="mt-4">
                            <h4 class="text-lg font-semibold text-gray-700">Candidates</h4>
                            <ul class="list-disc pl-4 mt-2">
                                @foreach ($election->candidates as $candidate)
                                    <li class="text-gray-600 capitalize">{{ $candidate->user->name }}</li>
                                @endforeach
                            </ul>
                        </div>

                       <a href="{{ route('vote.user', ['id' => $election->id]) }}" 
                        class="mt-4 w-full flex items-center justify-center px-8 py-2 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Vote Now
                        </a>

                    @else
                        <div class="mt-4">
                            <h4 class="text-lg font-semibold text-gray-700">No Candidates Added Yet</h4>
                            <span class="text-gray-600">Please come back again later.</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
            
        @else
            <div class="max-w-2xl mx-auto flex flex-col items-center justify-center px-4 sm:px-6 lg:px-4 py-4">
                 <div class="p-2 bg-red-100 rounded-full">
                    <x-heroicon-o-exclamation-circle class="w-8 h-8 text-red-600" />
                 </div>
                <span class="text-gray-600 font-semibold">No active election found.</span>
                <span class="text-gray-600">Please come back again when there are active elections.</span>

            </div>
        @endif
    </div>
</div>
