<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RuralConnect</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f7f6; color: #2c3e50; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 40px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand { font-size: 24px; font-weight: bold; color: #27ae60; text-decoration: none; }
        .nav-links { display: flex; gap: 20px; align-items: center; }
        .nav-links a { text-decoration: none; color: #4a5568; font-weight: 600; transition: color 0.3s; }
        .nav-links a:hover { color: #27ae60; }
        .hero-section { display: flex; flex-direction: column; justify-content: center; align-items: center; height: calc(100vh - 80px); text-align: center; padding: 0 20px; }
        .hero-section h1 { font-size: 48px; margin-bottom: 10px; color: #27ae60; }
        .hero-section p { font-size: 20px; color: #4a5568; max-width: 600px; }
        .logout-form { margin: 0; padding: 0; }
        .logout-btn { background: none; border: none; color: #4a5568; font-weight: 600; font-size: 16px; cursor: pointer; font-family: 'Segoe UI', sans-serif; transition: color 0.3s; }
        .logout-btn:hover { color: #27ae60; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="navbar-brand">RuralConnect</a>
        
        <div class="nav-links">
            @guest
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endguest

            @auth
                <span style="color: #27ae60; font-weight: bold;">Welcome, {{ Auth::user()->name }}</span>
                <form action="/logout" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    <div class="hero-section">
        <h1>RuralConnect</h1>
        <p>Welcome to the Hyperlocal Micro-Task Economy for Rural Areas.</p>
    </div>
</body>
</html>