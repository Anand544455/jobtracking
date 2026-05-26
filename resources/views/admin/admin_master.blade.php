<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Management System</title>
    
    <style>
        /* Base Styles */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            display: flex;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        .sidebar h2 { text-align: center; font-size: 20px; }

        .sidebar ul { list-style: none; padding: 0; margin-top: 30px; }

        .sidebar ul li { padding: 15px; border-bottom: 1px solid #34495e; }

        .sidebar ul li a { color: white; text-decoration: none; display: block; }

        .sidebar ul li:hover { background-color: #34495e; cursor: pointer; }

        /* Main Content Area */
        .main-content {
            flex-grow: 1;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Section Cards */
        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* --- ALL CASE TABLE STYLES --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table th { background-color: #f8f9fa; color: #333; }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-pending { background: #fff3cd; color: #856404; }

        /* --- ADD CASE FORM STYLES --- */
        .form-group { margin-bottom: 15px; }

        label { display: block; margin-bottom: 5px; font-weight: bold; }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box; /* Important for width */
        }

        .btn {
            background-color: #27ae60;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover { background-color: #219150; }

        hr { margin: 40px 0; border: 0; border-top: 1px solid #ccc; }
    </style>
</head>
<body>

  <div class="sidebar">
    <h2>Case Master</h2>
    <ul>
        <li><a href="{{ route('admin.all_cases') }}">All Cases</a></li>
        <li><a href="{{ route('admin.add_case') }}">Add New Case</a></li>
        <li>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
        </li>
    </ul>
</div>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
   <div class="main-content">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">@yield('page_title')</h1>
            <span>Welcome, <strong>{{ Auth::user()->name }}</strong></span>
        </div>

       @yield('content')
    </div>

</body>
</html>