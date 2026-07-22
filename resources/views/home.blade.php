<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuralConnect</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Hind Siliguri', 'Segoe UI', sans-serif; margin: 0; background-color: #f4f7f6; color: #2c3e50; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand { font-size: 24px; font-weight: bold; color: #27ae60; text-decoration: none; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: #4a5568; font-weight: 600; transition: color 0.3s; }
        .nav-links a:hover { color: #27ae60; }
        .hero-section { display: flex; flex-direction: column; justify-content: center; align-items: center; height: calc(100vh - 80px); text-align: center; padding: 0 20px; }
        .hero-section h1 { font-size: 48px; margin-bottom: 10px; color: #27ae60; }
        .hero-section p { font-size: 20px; color: #4a5568; max-width: 600px; }
        .logout-form { margin: 0; padding: 0; }
        .logout-btn { background: none; border: none; color: #4a5568; font-weight: 600; font-size: 16px; cursor: pointer; font-family: 'Hind Siliguri', 'Segoe UI', sans-serif; transition: color 0.3s; }
        .logout-btn:hover { color: #27ae60; }
        .lang-btn { background: #27ae60; color: white; border: none; border-radius: 20px; padding: 6px 16px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; font-family: 'Hind Siliguri', sans-serif; transition: background 0.2s; }
        .lang-btn:hover { background: #219150; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="navbar-brand">RuralConnect</a>

        <div class="nav-links">
            @guest
                <a href="/login">{{ __('messages.nav.login') }}</a>
                <a href="/register">{{ __('messages.nav.register') }}</a>
            @endguest

            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="/admin/users" style="color: #e53e3e; font-weight: bold; text-decoration: none;">Admin Panel</a>
                @endif

                <a href="/tasks/create" style="background: #2c3e50; color: white; padding: 6px 16px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 600; margin-right: 15px;">Post a Job</a>
                <a href="/my-tasks" style="color: #4a5568; font-weight: 600; text-decoration: none; margin-right: 15px;">My Tasks</a>
                <a href="/my-payments" style="color: #4a5568; font-weight: 600; text-decoration: none; margin-right: 15px;">My Payments</a>
                <a href="/my-badges" style="color: #4a5568; font-weight: 600; text-decoration: none; margin-right: 15px;">My Badges</a>
                
                @if(Auth::user()->role === 'admin')
                    <a href="/admin/users" style="color: #e53e3e; font-weight: bold; text-decoration: none;">Admin Panel</a>
                @endif
                
                <span style="color: #27ae60; font-weight: bold;">{{ __('messages.nav.welcome', ['name' => Auth::user()->name]) }}</span>
                <a href="/sms/dashboard">{{ __('messages.nav.sms_dashboard') }}</a>
                <form action="/logout" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">{{ __('messages.nav.logout') }}</button>
                </form>
            @endauth

            {{-- Language switcher --}}
            @php $switchTo = app()->getLocale() === 'en' ? 'bn' : 'en'; @endphp
            <a href="{{ route('lang.switch', $switchTo) }}" class="lang-btn">
                {{ __('messages.nav.switch_lang') }}
            </a>
        </div>
    </nav>

    <div class="hero-section">
        <h1>{{ __('messages.home.tagline') }}</h1>
        <p>{{ __('messages.home.subtitle') }}</p>
    </div>
</body>
</html>