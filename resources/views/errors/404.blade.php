<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found — RecruiterHub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;">
    <div class="confirm-card" style="margin: 0; width: 100%;">
        <div style="display: inline-flex; align-items: center; justify-content: center; padding: 6px 14px; border-radius: 9999px; background-color: var(--primary-soft); color: var(--primary-text); font-size: 13px; font-weight: 700;">
            404
        </div>

        <h1 style="font-size: 22px; font-weight: 700; color: var(--text-main); margin: 16px 0 8px;">
            Page not found
        </h1>

        <p style="font-size: 14px; color: var(--text-muted); line-height: 1.5; margin-bottom: 24px;">
            The page or record you are looking for does not exist, was moved to Trash, or belongs to another account.
        </p>

        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
            {{ auth()->check() ? 'Back to Dashboard' : 'Go to Sign in' }}
        </a>
    </div>
</body>
</html>