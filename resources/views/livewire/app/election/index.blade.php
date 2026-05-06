<div wire:poll.5000 class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28"
    x-data="{ modalOpen: @entangle('modalOpen') }" @keydown.escape.window="modalOpen = false">
    <h2 class="text-xl font-bold mb-4">Elections</h2>

    <div class="mt-4">
        <!-- Search Input -->
        <div class="mb-6 flex justify-end">
            <input type="text" wire:model.debounce.300ms="search" placeholder="Search by title or position..."
                class="max-w-[280px] w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />
        </div>

        <!-- Elections Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach ($elections as $election)
                @php
                    $statusColors = [
                        'Upcoming' => 'bg-blue-100 text-blue-800',
                        'Active' => 'bg-green-100 text-green-800',
                        'Completed' => 'bg-red-100 text-red-800',
                    ];
                    $status = ucfirst(strtolower($election->status));
                    $badgeColor = $statusColors[$status] ?? 'bg-gray-200 text-gray-800';
                @endphp

                <div
                    class="bg-white rounded-lg shadow-md p-6 flex flex-col justify-between hover:shadow-lg transition-shadow border border-gray-200">
                    <div>
                        <div class="flex items-center justify-between mb-3 gap-4">
                            <h2 class="text-xl font-semibold text-gray-900">{{ $election->title }}</h2>
                            <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $badgeColor }}">
                                {{ $status }}
                            </span>
                        </div>

                        @if ($election->position)
                            <p class="text-sm text-gray-600 mb-2">
                                Position: <span class="font-medium">{{ $election->position }}</span>
                            </p>
                        @endif

                        <p class="text-sm text-gray-600 mb-1">
                            <strong>Start Date:</strong> {{ $election->start_time->format('M d, Y') }}
                        </p>
                        <p class="text-sm text-gray-600 mb-3">
                            <strong>End Date:</strong> {{ $election->end_time->format('M d, Y') }}
                        </p>

                        <p class="text-sm text-gray-700 font-medium">
                            Candidates: {{ $election->candidates()->count() }}
                        </p>
                    </div>

                    <div class="mt-4">
                        <button wire:loading.attr="disabled" wire:target="openModal"
                            wire:click="openModal({{ $election->id }})"
                            class="inline-block px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                            <span wire:loading.remove wire:target="openModal">View Details</span>
                            <span wire:loading wire:target="openModal" class="inline-flex items-center">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            @endforeach

            @if ($search && $elections->isEmpty())
                <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center text-gray-500">
                    No elections found for search term.
                </div>
            @elseif ($elections->isEmpty())
                <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center text-gray-500">
                    No elections available.
                </div>
            @endif
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $elections->links('pagination::tailwind') }}
        </div>
    </div>

    <!-- Modal -->
    <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 flex items-center justify-center z-[999]" style="display: none;"
        @click.self="modalOpen = false" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-90"
            class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 mx-4" @click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-900" id="modal-title">
                    {{ $selectedElection?->title ?? 'Loading...' }}
                </h3>
                <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 focus:outline-none"
                    aria-label="Close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @if ($selectedElection)
                <div class="space-y-3 text-gray-700 text-sm">
                    @if ($selectedElection->status === 'active')
                        <div class="mb-4">
                            @if ($selectedElection->canUserVote(auth()->user()))
                                <div
                                    class="text-green-600 font-semibold p-4 flex items-center gap-3 bg-green-100 rounded">
                                    <x-heroicon-o-check-badge class="inline-block w-5 h-5 mr-1" />
                                    <span>You are eligible to vote in this election.</span>
                                </div>
                            @else
                                <div class="text-red-600 font-semibold p-4 flex items-center gap-3 bg-red-100 rounded">
                                    <x-heroicon-o-exclamation-circle class="inline-block w-5 h-5 mr-1" />
                                    <span>You are not eligible to vote in this election.</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if ($selectedElection->position)
                        <p><strong>Position:</strong> {{ $selectedElection->position }}</p>
                    @endif

                    <p>
                        <strong>Status:</strong>
                        @php
                            $statusColors = [
                                'Upcoming' => 'bg-blue-100 text-blue-800',
                                'Active' => 'bg-green-100 text-green-800',
                                'Completed' => 'bg-red-100 text-red-800',
                            ];
                            $status = ucfirst(strtolower($selectedElection->status));
                            $badgeColor = $statusColors[$status] ?? 'bg-gray-200 text-gray-800';
                        @endphp
                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full {{ $badgeColor }}">
                            {{ $status }}
                        </span>
                    </p>

                    <p><strong>Start Date:</strong> {{ $selectedElection->start_time->format('F d, Y') }}</p>
                    <p><strong>End Date:</strong> {{ $selectedElection->end_time->format('F d, Y') }}</p>
                    <p><strong>Number of Candidates:</strong> {{ $selectedElection->candidates()->count() }}</p>

                    <p><strong>Description:</strong> {{ $selectedElection->description }}</p>
                </div>
            @else
                <p class="text-center text-gray-500">Loading election details...</p>
            @endif

            <div class="mt-6 flex justify-end">
                <button @click="modalOpen = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
