
@props(["active" => false])

<a class="{{ $active ? 'bg-yellow-600 text-white rounded-2xl p-2 mt-4' : 'mt-4 text-yellow-500' }} block antialiased font-sans text-base leading-relaxed font-medium capitalize"
   {{$attributes}}>
    {{ $slot }}
</a>
