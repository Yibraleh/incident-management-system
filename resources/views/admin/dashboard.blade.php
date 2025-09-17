<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold">Welcome, Admin!</h3>
                <p class="mt-2">This is the admin dashboard. From here you can manage users, IT team, and reports.</p>


                <a href="{{ route('admin.reports') }}" 
   class="mt-4 inline-block bg-blue-600 text-black px-4 py-2 rounded-lg hover:bg-blue-700">
   View Resolved Problems Report
</a>

<a href="{{ route('admin.allProblems') }}" 
   class="mt-2 inline-block bg-green-600 text-black px-4 py-2 rounded hover:bg-green-700">
   View All Problems Report
   
   @if($overdueProblems > 0)
       <span class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
           {{ $overdueProblems }}
       </span>
   @endif
</a>


<a href="{{ route('admin.pendingUsers') }}" 
   class="relative inline-block bg-yellow-600 text-black px-4 py-2 rounded hover:bg-yellow-700">
   Pending Approvals
   @if($pendingCount > 0)
       <span class="absolute -top-2 -right-2 bg-red-600 text-black text-xs px-2 py-1 rounded-full">
           {{ $pendingCount }}
       </span>
   @endif
</a>

<a href="{{ route('admin.manageUsers') }}" 
   class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
   Manage Users
</a>


              
            </div>
        </div>
    </div>
</x-app-layout>
