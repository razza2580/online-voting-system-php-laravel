<x-layouts.app>
    @php
        $user = auth()->user();

        $upcomingElections = App\Models\Election::query()->upcoming()->count();
        $activeElections = App\Models\Election::query()->active()->count();

    @endphp
    <div class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28">
        <h2 class="text-xl font-bold mb-4">Dashboard</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Upcoming Elections -->
            <div
                class="rounded-xl bg-white shadow-lg p-6 flex flex-col items-center transition-transform hover:scale-105">
                <div class="mb-2 text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8v4l3 3"></path>
                        <circle cx="12" cy="12" r="10"></circle>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Upcoming Elections</h3>
                <p class="text-3xl font-bold text-gray-900" id="upcoming-elections">{{ $upcomingElections }}</p>
            </div>
            <!-- Active Elections -->
            <div
                class="rounded-xl bg-white shadow-lg p-6 flex flex-col items-center transition-transform hover:scale-105">
                <div class="mb-2 text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Active Elections</h3>
                <p class="text-3xl font-bold text-gray-900" id="active-elections">{{ $activeElections }}</p>
            </div>
            <!-- Completed Elections -->
            <div
                class="rounded-xl bg-white shadow-lg p-6 flex flex-col items-center transition-transform hover:scale-105">
                <div class="mb-2 text-gray-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9 12l2 2l4-4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Completed Elections</h3>
                <p class="text-3xl font-bold text-gray-900" id="completed-elections">
                    {{ App\Models\Election::query()->completed()->count() }}
                </p>
            </div>
            <!-- Your Votes -->
            <div
                class="rounded-xl bg-white shadow-lg p-6 flex flex-col items-center transition-transform hover:scale-105">
                <div class="mb-2 text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M8 12l2 2l4-4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Your Votes</h3>
                <p class="text-3xl font-bold text-gray-900" id="your-votes">{{ $user->votes()->count() }}</p>
            </div>
        </div>


        {{-- <div class="mt-6">
            <h3 class="font-bold mb-2">Recent Activities</h3>
            <div id="activities-list" class="space-y-2">
                <p class="text-gray-500">No recent activities</p>
            </div>
        </div> --}}
    </div>
</x-layouts.app>
