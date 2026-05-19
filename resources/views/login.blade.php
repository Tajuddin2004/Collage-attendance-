<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - College Attendance System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .logo p {
            color: #666;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }
        .alert.show {
            display: block;
        }
        .alert-error {
            background: #fee;
            color: #c00;
            border: 1px solid #fcc;
        }
        .alert-success {
            background: #efe;
            color: #0a0;
            border: 1px solid #cfc;
        }
        .test-accounts {
            margin-top: 30px;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .test-accounts h3 {
            font-size: 14px;
            margin-bottom: 10px;
            color: #667eea;
        }
        .test-accounts p {
            font-size: 12px;
            color: #666;
            margin: 5px 0;
        }
        .test-accounts code {
            background: #fff;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        .loading {
            display: none;
            text-align: center;
            margin-top: 10px;
        }
        .loading.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>🎓 College Attendance</h1>
            <p>QR-Based Attendance Management System</p>
        </div>

        <div id="alert" class="alert"></div>

        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn" id="loginBtn">Login</button>
            
            <div class="loading" id="loading">
                <p>Logging in...</p>
            </div>
        </form>

        <div class="test-accounts">
            <h3>🔐 Test Accounts</h3>
            <p><strong>Admin:</strong> <code>admin@college.edu</code> / <code>admin123</code></p>
            <p><strong>Faculty:</strong> <code>faculty@college.edu</code> / <code>faculty123</code></p>
            <p><strong>Student:</strong> <code>student@college.edu</code> / <code>student123</code></p>
        </div>

        <div style="text-align:center; margin-top:16px; padding-top:16px; border-top:1px solid rgba(0,0,0,0.08);">
            <p style="font-size:13px; color:#6b7280;">
                New student? 
                <a href="/register" style="color:#6366f1; font-weight:600; text-decoration:none;">
                    Create your account →
                </a>
            </p>
        </div>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const alert = document.getElementById('alert');
        const loginBtn = document.getElementById('loginBtn');
        const loading = document.getElementById('loading');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Show loading
            loginBtn.disabled = true;
            loading.classList.add('show');
            alert.classList.remove('show');

            try {
                const response = await fetch('{{ url("/api/auth/login") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (data.success) {
                    // Store token
                    localStorage.setItem('access_token', data.data.access_token);
                    localStorage.setItem('user', JSON.stringify(data.data.user));

                    // Show success
                    showAlert('success', `Welcome ${data.data.user.full_name}! Redirecting to ${data.data.user.role} dashboard...`);

                    // Redirect based on role
                    setTimeout(() => {
                        window.location.href = `{{ url('/') }}/${data.data.user.role}/dashboard`;
                    }, 1500);
                } else {
                    showAlert('error', data.message || 'Login failed');
                }
            } catch (error) {
                showAlert('error', 'Network error. Please try again.');
            } finally {
                loginBtn.disabled = false;
                loading.classList.remove('show');
            }
        });

        function showAlert(type, message) {
            alert.className = `alert alert-${type} show`;
            alert.textContent = message;
        }

        // Quick fill test account on click
        document.querySelectorAll('.test-accounts code').forEach((code, index) => {
            if (index % 2 === 0) {
                code.style.cursor = 'pointer';
                code.onclick = function() {
                    const accounts = [
                        { email: 'admin@college.edu', password: 'admin123' },
                        { email: 'faculty@college.edu', password: 'faculty123' },
                        { email: 'student@college.edu', password: 'student123' }
                    ];
                    const account = accounts[Math.floor(index / 2)];
                    document.getElementById('email').value = account.email;
                    document.getElementById('password').value = account.password;
                };
            }
        });
    </script>
</body>
</html>
