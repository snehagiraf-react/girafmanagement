<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Employee</title>
    @vite('resources/css/app.css')
</head>
<body>
<div class="min-h-screen bg-gray-100 p-6">
<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md p-8">

        <h3 class="text-2xl font-bold text-gray-800 mb-2">
            Register Employee
        </h3>

        <p class="text-gray-500 text-sm mb-8">
            Enter the employee details below.
        </p>

        <form class="grid grid-cols-1 md:grid-cols-2 gap-6" method="POST" action="/employee">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Employee Name
                </label>
                <input type="text" name="name"
                    placeholder="Enter employee name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Email
                </label>
                <input type="email" name="email"
                    placeholder="Enter email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Phone
                </label>
                <input type="tel" name="phone"
                    placeholder="Enter phone number"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Position
                </label>
                <input type="text" name="position"
                    placeholder="Enter position"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Department
                </label>
                <input type="text" name="department"
                    placeholder="Enter department"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Hire Date
                </label>
                <input type="date" name="hire_date"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Address
                </label>
                <textarea name="address" rows="3"
                    placeholder="Enter address"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none"></textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>
                <input type="password" name="password"
                    placeholder="Enter password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none">
            </div>

            <div class="md:col-span-2 flex justify-end gap-3 border-t pt-6">

                <button type="submit"
                    class="px-6 py-3 rounded-lg bg-yellow-600 text-white font-semibold hover:bg-black hover:text-yellow-600 transition">
                    Register Employee
                </button>

            </div>

        </form>
    </div>
</div>
</body>
</html>
