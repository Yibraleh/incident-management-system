<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            IT Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">All Submitted IT Problems</h3>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="px-4 py-2 border">ID</th>
                            <th class="px-4 py-2 border">User</th>
                            <th class="px-4 py-2 border">Title</th>
                            <th class="px-4 py-2 border">Description</th>
                            <th class="px-4 py-2 border">Submitted At</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($problems as $problem)
                            <tr>
                                <td class="px-4 py-2 border">{{ $problem->id }}</td>
                                <td class="px-4 py-2 border">{{ $problem->user->name }}</td>
                                <td class="px-4 py-2 border">{{ $problem->title }}</td>
                                <td class="px-4 py-2 border">{{ $problem->description }}</td>
                                <td class="px-4 py-2 border">{{ $problem->created_at->format('Y-m-d H:i') }}</td>

                                <td class="px-4 py-2 border font-bold
                                    @if($problem->status == 'pending') text-red-500
                                    @elseif($problem->status == 'in_progress') text-yellow-500
                                    @else text-green-600
                                    @endif">
                                    {{ ucfirst(str_replace('_',' ', $problem->status)) }}
                                </td>
                                

                               <td class="px-4 py-2 border">
    @if($problem->status == 'pending')
        <form method="POST" action="{{ route('problems.updateStatus', [$problem->id, 'in_progress']) }}">
            @csrf
            <button class="bg-yellow-500 px-3 py-1 rounded text-black">Mark In Progress</button>
        </form>
    @elseif($problem->status == 'in_progress')
        <form method="POST" action="{{ route('problems.updateStatus', [$problem->id, 'resolved']) }}">
            @csrf
            <button class="bg-green-600 px-3 py-1 rounded text-black">Mark Resolved</button>
        </form>
    @else
        <span class="text-gray-500">✔ Completed</span>
    @endif
</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
