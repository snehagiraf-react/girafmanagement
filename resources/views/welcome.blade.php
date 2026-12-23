<x-layout>

<h1>Welcome to Giraf Management</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif
</x-layout>