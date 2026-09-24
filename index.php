<!DOCTYPE html>
<html>
<head>
    <title>SNS College Jehanabad - Attendance Management System</title>

    <style>
        /* Only index specific styles (won’t affect other pages) */

        body{
            margin:0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        /* NAVBAR */
        .navbar{
            background:#0b5ed7;
            color:white;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:10px 20px;
        }

        .nav-left{
            display:flex;
            align-items:center;
            gap:10px;
        }

        .nav-left img{
            width:50px;
            height:50px;
            border-radius:50%;
            background:white;
        }

        .college-name{
            font-size:20px;
            font-weight:bold;
        }

        /* Admin small header link (not button) */
        .admin-link a{
            color:white;
            text-decoration:none;
            font-size:14px;
        }

        .admin-link a:hover{
            text-decoration:underline;
        }

        /* HERO SECTION */
        .main-container{
            text-align:center;
            margin-top:80px;
        }

        .title{
            font-size:36px;
            color:#0b5ed7;
            font-weight:bold;
        }

        .subtitle{
            font-size:18px;
            color:#555;
            margin-bottom:40px;
        }

        /* CARD */
        .card{
            width:400px;
            margin:auto;
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 8px 25px rgba(0,0,0,0.1);
        }

        .login-btn{
            width:100%;
            padding:15px;
            font-size:20px;
            background:#198754;
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
        }

        .login-btn:hover{
            background:#157347;
        }

        .features{
            margin-top:30px;
            color:#666;
            font-size:14px;
        }

        .footer{
            margin-top:80px;
            text-align:center;
            color:#777;
            font-size:13px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="nav-left">
            <!-- Your Logo -->
            <img src="logo.png" alt="SNS College Logo">
            <div class="college-name">SNS College, Jehanabad</div>
        </div>

        <!-- Hidden style admin access (professional) -->
        <div class="admin-link">
            <a href="admin_login.php">Admin</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="title">Attendance Management System</div>
        <div class="subtitle">
            Smart Digital Attendance Portal for Teachers
        </div>

        <div class="card">
            <h2>Teacher Login</h2>
            <p>Login to mark attendance and view your report</p>

            <a href="teacher_login.php">
                <button class="login-btn">Login as Teacher</button>
            </a>

            <div class="features">
                ✔ Mark Daily Attendance<br>
                ✔ View Attendance Report<br>
                ✔ Secure Login System
            </div>
        </div>
    </div>

    <div class="footer">
        © 2026 SNS College Jehanabad | BCA Final Year Project - Attendance Management System
    </div>

</body>
</html>