
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>

    <!-- Tailwind CSS -->
     @vite('resources/css/app.css')
</head>

<body>

    <!-- Your complete header and mobile menu here -->

    <header class="bg-black shadow-md">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div>
                <img src="/storage/images/logo.png" alt="Logo" class="h-8">
            </div>

            <div class="hidden md:flex items-center gap-8">
                <x-nav />
            </div>

            <div class="hidden md:flex gap-3">
                <a href="/login" class="border border-yellow-600 text-white px-4 py-2 rounded-lg">
                    Login
                </a>
                <a href="/employee/create" class="bg-yellow-600 text-white px-4 py-2 rounded-lg">
                    Register
                </a>
            </div>

            <button id="menuBtn" class="md:hidden text-2xl text-amber-50">
                ☰
            </button>
        </nav>

        <div id="mobileMenu" class="hidden md:hidden px-6 pb-4 space-y-3">
            <x-nav />
        </div>
    </header>

    <!-- JavaScript -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>
</html>
