<x-layout>

    @if(session('success'))
        <div class="border border-amber-500 bg-amber-200 p-3 mb-3">
            <p class="text-amber-700">{{ session('success') }}</p>
        </div>
    @endif

     <div class="border border-amber-500 bg-amber-200 p-3 mb-3">
        <p class="text-amber-700">{{ $employee->name }}</p>
            <p class="text-amber-700">{{ $employee->email }}</p>
            <p class="text-amber-700">{{ $employee->phone }}</p>
            <p class="text-amber-700">{{ $employee->position }}</p>
            <p class="text-amber-700">{{ $employee->department }}</p>
            <p class="text-amber-700">{{ $employee->hire_date }}</p>
            <p class="text-amber-700">{{ $employee->address }}</p>
    </div>

</x-layout>