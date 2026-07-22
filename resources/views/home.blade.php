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

        /* Calculator Styles */
        .calculator-section { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 500px; width: 100%; margin: 0 auto; }
        .calculator-section h3 { margin-top: 0; color: #27ae60; font-size: 24px; margin-bottom: 20px; }
        .calc-form-group { margin-bottom: 15px; display: flex; flex-direction: column; text-align: left; }
        .calc-form-group label { font-weight: 600; font-size: 14px; margin-bottom: 5px; color: #4a5568; }
        .calc-form-group input { padding: 10px; border: 1px solid #cbd5e0; border-radius: 5px; font-size: 16px; }
        .calc-form-group input:focus { outline: none; border-color: #27ae60; }
        .calc-btn { background: #2c3e50; color: white; border: none; padding: 12px; font-weight: bold; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; transition: background 0.3s; margin-top: 10px; }
        .calc-btn:hover { background: #1a252f; }
        .calc-result { margin-top: 20px; text-align: center; display: none; padding: 15px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; }
        .calc-result span { font-size: 32px; font-weight: bold; color: #166534; display: block; margin-top: 5px; }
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

        <div style="margin: 24px 0; text-align: center;">
            <a href="/impact" style="display: inline-block; background: #27ae60; color: white; text-decoration: none; padding: 14px 26px; border-radius: 999px; font-size: 16px; font-weight: 700;">View Impact Dashboard</a>
        </div>

        <!-- Interactive Fair Wage Calculator -->
        <div class="calculator-section">
            <h3>Fair Wage Calculator</h3>
            <div class="calc-form-group">
                <label>Total Budget / Wage (৳)</label>
                <input type="number" id="calc-total-wage" placeholder="e.g. 1000" min="1">
            </div>
            <div class="calc-form-group">
                <label>Number of Workers Needed</label>
                <input type="number" id="calc-workers" placeholder="e.g. 4" min="1">
            </div>
            <button class="calc-btn" onclick="calculateFairWage()">Calculate Fair Cut</button>

            <div class="calc-result" id="calc-result-box">
                Guaranteed Fair Wage Per Worker:
                <span id="calc-fair-wage-amount">৳0.00</span>
            </div>
        </div>
    </div>

    <!-- Javascript for the Calculator -->
    <script>
        function calculateFairWage() {
            let totalWage = parseFloat(document.getElementById('calc-total-wage').value);
            let workers = parseInt(document.getElementById('calc-workers').value);
            let resultBox = document.getElementById('calc-result-box');
            let amountDisplay = document.getElementById('calc-fair-wage-amount');

            if (isNaN(totalWage) || isNaN(workers) || workers <= 0 || totalWage <= 0) {
                alert("Please enter valid numbers for the budget and group size.");
                return;
            }

            let fairWage = totalWage / workers;
            amountDisplay.innerText = "৳" + fairWage.toFixed(2);
            resultBox.style.display = "block";
        }
    </script>

</body>
</html>
