<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'CCS Website')</title>
  <style>
    body { font-family: system-ui, Arial, sans-serif; margin:0; color:#222; }
    .header { background:#0ea5e9; color:#fff; padding:16px 24px; }
    nav a { margin-right:12px; text-decoration:none; color:#fff; font-weight:600; }
    .active { text-decoration: underline; }
    .container { max-width:960px; margin:24px auto; padding:0 16px; }
    .footer { background:#f1f5f9; padding:16px 24px; text-align:center; margin-top:48px; }
  </style>
</head>
<body>
  <header class="header">
    <h1>College of Computer Studies</h1>
    @include('partials.nav')
  </header>

  <main class="container">
    @yield('content')
  </main>

  <footer class="footer">
    <small>&copy; {{ date('Y') }} CCS Department</small>
  </footer>
</body>
</html>
