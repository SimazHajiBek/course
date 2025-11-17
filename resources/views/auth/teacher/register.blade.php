<x-layouts.app-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
        <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8">

            <h2 class="text-2xl font-bold text-center mb-6 text-green-600">تسجيل مدرس جديد</h2>

            @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm text-center">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('teacher.register.submit') }}" class="space-y-4">
                @csrf

                <input type="text" name="name" placeholder="الاسم الكامل"
                    class="w-full border p-3 rounded" required>

                <input type="email" name="email" placeholder="البريد الإلكتروني"
                    class="w-full border p-3 rounded" required>

                <input type="text" name="mobile" placeholder="رقم الهاتف"
                    class="w-full border p-3 rounded" required>

                <input type="password" name="password" placeholder="كلمة المرور"
                    class="w-full border p-3 rounded" required>

                <input type="password" name="password_confirmation" placeholder="تأكيد كلمة المرور"
                    class="w-full border p-3 rounded" required>

                <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700">
                    تسجيل
                </button>
            </form>

        </div>
    </div>
</x-layouts.app-layout>