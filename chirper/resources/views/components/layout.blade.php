<!DOCTYPE html>
<html lang="en" data-theme="lofi">
<!-- This is the file named layout blade php -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Chirperino' : 'Chriper lul' }}</title>
    <!-- The '{_{ ... }} syntax is Blade’s “echo with escaping,” which compiles to <_?php echo e(...); ?> -->

    {{-- 
<title>{{ isset($title) ? $title . ' - Chirper' : 'Chriper' }}</title>

{{ }} = Blade's echo → compiles to: <_?php echo e(...); ?> (escaped output).

Inside is pure PHP:
- isset($title) checks if $title exists and is not null.
- ?: is the ternary operator: condition ? value_if_true : value_if_false.
- $title . ' - Chirper' uses . for string concatenation.

So:
If $title is set → "TITLE - Chirper".
If not → "Chriper".

Final browser output example:
<title>Home - Chirper</title> or <title>Chriper</title>.
--}}

    <link rel="preconnect" href="<https://fonts.bunny.net>">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-200 font-sans">
    <nav class="navbar bg-base-100">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">🐦 Chirper</a>
        </div>
        <div class="navbar-end gap-2">
            <a href="#" class="btn btn-ghost btn-sm">Sign In</a>
            <a href="#" class="btn btn-primary btn-sm">Sign Up</a>
        </div>
    </nav>

    <main class="flex-1 container mx-auto px-4 py-8">
        {{ $slot }}
    </main>


    <footer class="footer footer-center p-5 bg-base-300 text-base-content text-xs">
        <div>
            <p>© 2025 Chirper - Built with Laravel and ❤️</p>
        </div>
    </footer>
</body>

</html>
