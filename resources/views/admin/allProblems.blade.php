<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Problems Report') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4">All Problems</h3>

            <table class="min-w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 border">Title</th>
                        <th class="px-4 py-2 border">Description</th>
                        <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Assigned IT Member</th>
                        <th class="px-4 py-2 border">Created At</th>
                        <th class="px-4 py-2 border">Alert</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($problems as $problem)
                    @php
                        $created = \Carbon\Carbon::parse($problem->created_at);
                        $alertTime = $created->addMinutes(2); // schedule: 2 minutes
                        $showAlert = in_array($problem->status, ['pending', 'in_progress']) && now()->greaterThan($alertTime);
                    @endphp
                    <tr @if($showAlert) class="bg-red-100" @endif>
                        <td class="px-4 py-2 border">{{ $problem->title }}</td>
                        <td class="px-4 py-2 border">{{ $problem->description }}</td>
                        <td class="px-4 py-2 border">{{ ucfirst(str_replace('_', ' ', $problem->status)) }}</td>
                        <td class="px-4 py-2 border">{{ optional($problem->itMember)->name ?? 'N/A' }}</td>
                        <td class="px-4 py-2 border">{{ $created->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-2 border">
                            @if($problem->status == 'resolved')
                                <span class="text-green-700 font-bold">✅ On Schedule</span>
                            @elseif($showAlert)
                                <span class="text-red-700 font-bold">⚠ Problem not addressed in 2 min!</span>
                            @else
                                <span class="text-blue-700 font-bold">⏳ In Process</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
