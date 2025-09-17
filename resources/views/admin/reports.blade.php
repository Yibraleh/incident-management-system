<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Resolved Problems Report') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4">Resolved Problems</h3>

            @if($resolvedProblems->count())
                <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">Title</th>
                            <th class="px-4 py-2 border">Description</th>
                            <th class="px-4 py-2 border">Resolved At</th>
                             <th class="px-4 py-2 border">Resolved By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resolvedProblems as $problem)
                            <tr>
                                <td class="px-4 py-2 border">{{ $problem->title }}</td>
                                <td class="px-4 py-2 border">{{ $problem->description }}</td>
                                <td class="px-4 py-2 border">{{ $problem->updated_at->format('Y-m-d H:i') }}</td>
                                 <td class="px-4 py-2 border"> {{ $problem->itMember ? $problem->itMember->name : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No resolved problems found.</p>
            @endif
        </div>
    </div>
</x-app-layout>
