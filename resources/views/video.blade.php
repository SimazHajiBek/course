<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Viewer</title>
    <style>
        body {
            height: 100vh;
            /* يجعل ارتفاع الصفحة يغطي كامل الشاشة */
            display: flex;
            /* نفعّل flexbox */
            justify-content: center;
            /* توسيط أفقي */
            align-items: center;
            /* توسيط عمودي */
            background-color: #f8f9fa;
            /* لون خلفية فاتح */
            font-family: Arial, sans-serif;
        }

        .container {
            text-align: center;
            /* يجعل النص والعناصر داخلها بالوسط */
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        iframe {
            border-radius: 10px;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>
            Video viewer({{$video -> viewer}})
        </h1>
        <iframe width="560" height="315" src="https://www.youtube.com/embed/SZP46p6QXac?si=kuI3Q0xy39Mc5xlK" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
</body>

</html>