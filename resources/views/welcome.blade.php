<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Test Notifications</title>
    @vite(['resources/js/app.js'])
    <script>
        window.Laravel = { userId: {{ auth()->id() ?? 23 }} };
// console.log('userId');

    </script>
</head>
<body>
    <h1>اختبار إشعار البث</h1>
</body>
</html>
