<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>إشعار من النظام</title>
</head>

<body style="font-family: sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="background: #fff; border-radius: 10px; padding: 20px; max-width: 600px; margin: auto;">
        <h2 style="color: #2c3e50;">مرحباً {{ $user->name ?? 'مستخدم' }} 👋</h2>
        <p style="font-size: 16px; color: #333;">
            هذا إشعار يومي من النظام.
        </p>
        <p style="font-size: 15px; color: #555;">
            {{ $data['message'] ?? 'نشكرك على استخدامك لخدماتنا.' }}
        </p>
        <hr>
        <p style="font-size: 13px; color: #999;">
            &copy; {{ date('Y') }} جميع الحقوق محفوظة.
        </p>
    </div>
</body>

</html>