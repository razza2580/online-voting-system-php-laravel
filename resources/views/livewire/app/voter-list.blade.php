<div class="bg-white p-6 rounded-lg shadow max-w-7xl mx-auto px-4 sm:px-6 lg:px-4 py-4 mt-28">
    <h2 class="text-xl font-bold mb-4">Voter List</h2>
    <div class="mt-4">
        <div class="mb-6 flex justify-end">
            <input type="text" wire:model.live="search"
                placeholder="Search by name, email, ID, faculty, semester, or course..."
                class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-200">
            <table class="min-w-full bg-white divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Student ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Faculty</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Semester</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Course</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if ($search)
                        @forelse ($voterList as $voter)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $voter->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->student_id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->faculty->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->semester->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->course->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No voters found matching the search term.
                                </td>
                            </tr>
                        @endforelse
                    @else
                        @forelse ($voterList as $voter)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $voter->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->student_id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->faculty->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->semester->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-800">{{ $voter->course->name }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No voters found.</td>
                            </tr>
                        @endforelse
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $voterList->links('pagination::tailwind') }}
        </div>
    </div>
</div>
