<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Redirecting to eSewa</title>
</head>
<body>
    <p>Redirecting to eSewa…</p>
    <form id="esewa-redirect-form" method="POST" action="{{ $url }}">
        @foreach ($f as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
        @endforeach
        <button type="submit">Continue to eSewa</button>
    </form>
    <script>
        document.getElementById('esewa-redirect-form').submit();
    </script>
</body>
</html>
