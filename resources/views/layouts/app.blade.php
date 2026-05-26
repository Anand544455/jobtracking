<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Data Engineers</title>
    <style>
        :root {
            --primary: #0d9488;
            --primary-hover: #0f766e;
            --dark-bg: #111827;
            --text-main: #374151;
            --text-light: #6b7280;
            --border: #e5e7eb;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .login-container {
            background: var(--white);
            width: 1000px;
            max-width: 95%;
            height: 600px;
            display: flex;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .left-panel {
            flex: 1; 
            background-color: #fafafa; 
            padding: 40px;
            display: flex; 
            flex-direction: column; 
            justify-content: center; /* Vertically centered */
            align-items: center;     /* Horizontally centered */
            border-right: 1px solid var(--border); 
            text-align: center;
        }

        /* Logo ko bada aur center kiya gaya hai */
        .brand-logo { 
            width: 300px; /* Size badha di gayi hai */
            height: auto; 
            margin-bottom: 30px; 
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.05));
        }
        
        .left-panel h2 { 
            color: var(--dark-bg); 
            font-size: 1.6rem; 
            margin-bottom: 12px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
        }

        .left-panel p { 
            color: var(--text-light); 
            font-size: 1rem; 
            line-height: 1.6; 
            max-width: 80%;
        }

        .right-panel { flex: 1; padding: 40px; display: flex; flex-direction: column; }
        .tabs { display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); margin-bottom: 30px; }
        .tab { 
            padding: 12px 15px; cursor: pointer; font-weight: 600; font-size: 0.85rem; 
            color: var(--text-light); text-transform: uppercase; text-decoration: none; border-bottom: 3px solid transparent; 
            transition: 0.3s;
        }
        .tab.active { color: var(--primary); border-bottom: 3px solid var(--primary); }

        .form-header h1 { font-size: 1.8rem; color: var(--dark-bg); margin-bottom: 25px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; }
        .input-group input { width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: 6px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1); }

        .form-options { display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem; margin-bottom: 25px; }
        .form-options a { color: var(--primary); text-decoration: none; font-weight: 500; }
        
        .btn-login { 
            width: 100%; 
            background-color: var(--primary); 
            color: white; 
            padding: 14px; 
            border: none; 
            border-radius: 6px; 
            font-weight: 600; 
            font-size: 1rem;
            cursor: pointer; 
            transition: 0.3s; 
        }
        .btn-login:hover { background-color: var(--primary-hover); transform: translateY(-1px); }
        
        .footer-links { margin-top: auto; text-align: center; font-size: 0.85rem; color: var(--text-light); }
        .footer-links a { color: var(--primary); text-decoration: none; font-weight: 600; }

        @media (max-width: 850px) { .left-panel { display: none; } .login-container { width: 450px; height: auto; padding: 20px 0; } }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-panel">
            <img src="{{ asset('images/Data-Engineers-Logo.webp') }}" alt="Data Engineers Logo" class="brand-logo">
            
            <h2>Data Recovery Flow</h2>
            <p>Secure Access to Your Data Recovery Dashboard. Please select your role to proceed.</p>
        </div>

        <div class="right-panel">
            <div class="tabs">
                <a href="{{ url('/admin/login') }}" class="tab {{ Request::is('admin/login') ? 'active' : '' }}">Admin</a>
                <a href="{{ url('/staff/login') }}" class="tab {{ Request::is('staff/login') ? 'active' : '' }}">Staff</a>
                <a href="{{ url('/engineer/login') }}" class="tab {{ Request::is('engineer/login') ? 'active' : '' }}">Engineer</a>
                <a href="{{ url('/customer/login') }}" class="tab {{ Request::is('customer/login') ? 'active' : '' }}">Customer</a>
            </div>

            @yield('content')
        </div>
    </div>
</body>
</html>