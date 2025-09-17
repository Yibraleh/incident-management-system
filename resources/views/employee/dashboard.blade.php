<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Welcome, {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold">Submit IT Support Request</h3>

                @if(session('success'))
                    <div class="text-green-600 font-semibold mt-2">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('problems.store') }}" class="mt-4" onsubmit="return setTitle()">
                    @csrf

                    <!-- Title as dropdown with Other option -->
                    <div>
                        <label class="block font-medium">Title</label>
                        <select id="title_select" class="border rounded p-2 w-full" onchange="checkOther(this)">
                            <option value="">-- Select an IT Problem --</option>
                            <option value="Computer not working">Computer not working</option>
                            <option value="Printer not working">Printer not working</option>
                            <option value="Network issue">Network issue</option>
                            <option value="Software installation">Software installation</option>
                            <option value="Email problem">Email problem</option>
                            <option value="Slow computer">Slow computer</option>
                            <option value="Other">Other</option>
                        </select>

                        <!-- Hidden input for custom title -->
                        <input type="text" name="title" id="custom_title" class="border rounded p-2 w-full mt-2 hidden" placeholder="Please specify your problem">
                    </div>

                    <div class="mt-3">
                        <label class="block font-medium">Description</label>
                        <textarea name="description" class="border rounded p-2 w-full"></textarea>
                    </div>

                    <button type="submit"
                        class="mt-4 bg-blue-600 text-black px-4 py-2 rounded">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function checkOther(select) {
            const customInput = document.getElementById('custom_title');
            if (select.value === 'Other') {
                customInput.classList.remove('hidden');
                customInput.required = true;
                customInput.value = '';
            } else {
                customInput.classList.add('hidden');
                customInput.required = false;
                customInput.value = select.value; // Set selected option as title
            }
        }

        function setTitle() {
            const select = document.getElementById('title_select');
            const input = document.getElementById('custom_title');

            if (select.value !== 'Other') {
                // If not Other, put selected value in hidden input for submission
                input.value = select.value;
            }
            return true; // submit form
        }

        // Initialize input if page reloads with old value
        window.addEventListener('DOMContentLoaded', () => {
            const select = document.getElementById('title_select');
            const input = document.getElementById('custom_title');
            if (select.value === 'Other') {
                input.classList.remove('hidden');
                input.required = true;
            } else if (select.value) {
                input.value = select.value;
            }
        });
    </script>



  {{-- Show employee’s submitted problems --}}
    <div class="bg-white shadow-md rounded p-6">
        <h2 class="text-xl font-bold mb-4">My Submitted Problems</h2>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">Title</th>
                    <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">Status</th>
                </tr>
            </thead>


            <tbody>
               @foreach(auth()->user()->problems as $problem)
<tr>
    <td class="px-4 py-2 border">{{ $problem->title }}</td>
    <td class="px-4 py-2 border">{{ $problem->description }}</td>
    <td class="px-4 py-2 border">
        <span class="font-bold">
            {{ ucfirst(str_replace('_', ' ', $problem->status)) }}
        </span>
    </td>
</tr>
@endforeach
    </tbody>

    
</table>

</x-app-layout>
