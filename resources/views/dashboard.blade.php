<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Warning message for defaulted session -->
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
                <p class="font-bold">Notice</p>
                <p>
                    If you see this message, it may mean you did not log out properly last time, or your session has expired.
                    Please make sure to log out properly to avoid access issues or data inconsistencies.
                </p>
            </div>

            <!-- Main dashboard card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h1 class="text-2xl font-bold mb-2">Welcome to the Incident Management Dashboard</h1>
                <p class="mb-4">This is the home page of your incident management system.</p>
                
                <!-- Logout form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Optional info / links -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p>For more information, visit our <a href="https://example.com" class="text-blue-600 hover:underline">documentation</a>.</p>
            </div>

            <!-- Footer -->
            <footer class="mt-6 text-center text-gray-500">
                <p>&copy; 2025 Incident Management Dashboard. All rights reserved.</p>
            </footer>
        </div>
    </div>
</x-app-layout>
