<x-layouts.app>
    <div class="bg-blue-500 min-h-[70vh] flex justify-center items-center">
        <div
            class="flex flex-col justify-center items-center text-center px-4 sm:px-6 lg:px-4 pt-32 pb-16 max-w-7xl mx-auto">
            <h1 class="text-3xl font-bold text-white">Welcome to Smart Online Voting System</h1>
            <p class="mt-4 text-lg text-white">Secure, Transparent & Smart Voting System for College Election.</p>
            <a href="{{ route('dashboard') }}"
                class="rounded-md bg-gray-200 hover:bg-yellow-400 px-4 py-2 text-gray-800 hover:text-black transition-all duration-300 ease-in-out mt-4">Get
                Started</a>
        </div>


    </div>

    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-4">
            <h2 class="text-3xl font-bold text-gray-900">Features</h2>
            <p class="mt-4 text-lg text-gray-600">Smart Online Voting System is a secure, transparent, and smart voting
                system for College Election. It has many features which can help you to manage your election easily.</p>
            <ul class="mt-8 space-y-4">
                <li class="flex items-center">
                    <span class="flex items-center justify-center h-10 w-10 rounded-full bg-green-500 text-white">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <p class="ml-4">Security: Our system is secure and ensure the integrity of the election.</p>
                </li>
                <li class="flex items-center">
                    <span class="flex items-center justify-center h-10 w-10 rounded-full bg-green-500 text-white">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <p class="ml-4">Transparency: Our system is transparent and ensure the transparency of the
                        election.</p>
                </li>
                <li class="flex items-center">
                    <span class="flex items-center justify-center h-10 w-10 rounded-full bg-green-500 text-white">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <p class="ml-4">Smart: Our system is smart and can help you to make your election more easily.</p>
                </li>
            </ul>
        </div>
    </section>
</x-layouts.app>
