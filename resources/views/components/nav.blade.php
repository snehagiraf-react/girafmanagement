      <x-nav-link href="/" :active='request()->is("/")'>Home</x-nav-link>
      <x-nav-link href="home" :active='request()->is("home")'>About</x-nav-link>

      @if(session('employee_id'))

  <x-nav-link
        href="{{ route('employee.profile') }}"
        :active="request()->routeIs('employee.profile')">
        Profile
    </x-nav-link>

      @endif

<x-nav-link href="user_registrations" :active='request()->is("user_registrations")'>Blogs</x-nav-link>
      <x-nav-link href="contact" :active='request()->is("contact")'>Contact Us</x-nav-link>
