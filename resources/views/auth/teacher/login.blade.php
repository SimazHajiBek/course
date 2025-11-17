<x-layouts.app-layout>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8">

            <h2 class="text-2xl font-bold text-center mb-6 text-green-600">
                Login as teacher
            </h2>

            @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm text-center">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('teacher.login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Your Email</label>
                    <input type="email" name="email" required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring focus:ring-green-200">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring focus:ring-green-200">
                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Login
                </button>



            </form>

        </div>
    </div>
</x-layouts.app-layout>