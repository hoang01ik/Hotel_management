<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxHome - Đăng nhập</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #111827;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
            --slate-500: #64748b;
            --slate-900: #0f172a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--slate-900);
            -webkit-font-smoothing: antialiased;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 2.5rem;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05);
            border: 1px solid var(--slate-100);
        }

        .header { text-align: center; margin-bottom: 2.5rem; }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 1rem;
        }

        .title {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--slate-900);
        }

        .subtitle {
            font-size: 0.875rem;
            color: var(--slate-500);
            margin-top: 0.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--slate-700);
        }

        input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #fff;
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--slate-950);
            transition: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        input:focus {
            outline: none;
            border-color: var(--slate-900);
            box-shadow: 0 0 0 4px rgba(0,0,0,0.03);
            transform: translateY(-1px);
        }

        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .btn-login:hover {
            background: #000;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        .error-msg {
            background: #fef2f2;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: #991b1b;
            font-size: 0.8125rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border: 1px solid #fee2e2;
            text-align: center;
        }

        .footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.75rem;
            color: var(--slate-400);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header">
            <div class="logo-icon">H</div>
            <h1 class="title">LuxHome</h1>
            <p class="subtitle">Hệ thống quản trị khách sạn hiện đại</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="index.php?controller=Auth&action=login" method="POST">
            <div class="form-group">
                <label for="username">Tên đăng nhập</label>
                <input type="text" id="username" name="username" placeholder="Nhập mã nhân viên hoặc email" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu bảo mật</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Đăng nhập ngay</button>
        </form>

        <div class="footer">
            &copy; 2026 LuxHome Hotel MS. All rights reserved.
        </div>
    </div>
</body>
</html>
