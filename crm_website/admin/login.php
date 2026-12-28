<?php
// public_html/admin/login.php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (isAuthenticated()) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (loginUser($username, $password, $pdo)) {
        header('Location: ' . ADMIN_URL . 'index.php');
        exit;
    } else {
        $error_message = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASCA CRM | Secure Login</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/ASCA_logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg-base: #030712;
            --primary: #8b5cf6;
            --secondary: #0ea5e9;
            --accent: #f43f5e;
            --glass-bg: rgba(17, 24, 39, 0.7);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        /* -- Cinematic Background -- */
        .bg-mesh {
            position: absolute; inset: -50%; z-index: 0;
            background: 
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(14, 165, 233, 0.15) 0%, transparent 30%);
            animation: meshFloat 20s infinite alternate ease-in-out;
            pointer-events: none;
        }
        @keyframes meshFloat { 100% { transform: rotate(10deg) scale(1.1); } }
        
        /* -- Floating Particles -- */
        .particles { position: absolute; inset: 0; z-index: 1; pointer-events: none; }
        .particle {
            position: absolute; background: white; border-radius: 50%;
            opacity: 0.3; animation: floatUp linear infinite;
        }
        @keyframes floatUp {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            20% { opacity: 0.5; }
            80% { opacity: 0.1; }
            100% { transform: translateY(-10vh) scale(1); opacity: 0; }
        }

        /* -- Login Container -- */
        .login-wrapper {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px;
            padding: 2rem;
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0; transform: translateY(30px);
        }
        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255,255,255,0.02) inset;
            position: relative;
            overflow: hidden;
        }
        
        /* Top Glow line */
        .glass-panel::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), var(--secondary), transparent);
            animation: scanline 3s linear infinite;
        }
        @keyframes scanline { 0% { background-position: -400px 0; } 100% { background-position: 400px 0; } }

        .brand-sect { text-align: center; margin-bottom: 2.5rem; }
        .brand-icon {
            width: 64px; height: 64px; margin: 0 auto 1.25rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-size: 1.75rem; color: white;
            box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.5);
            animation: pulse-icon 2s infinite alternate;
        }
        @keyframes pulse-icon { to { transform: scale(1.05); box-shadow: 0 15px 35px -5px rgba(139, 92, 246, 0.7); } }
        .brand-title { font-family: 'Space Grotesk', sans-serif; font-size: 1.75rem; font-weight: 700; letter-spacing: -0.05em; margin-bottom: 0.25rem; }
        .brand-subtitle { color: var(--text-muted); font-size: 0.85rem; letter-spacing: 0.05em; text-transform: uppercase; font-weight: 600; }

        /* -- Form Elements -- */
        .form-group { margin-bottom: 1.5rem; position: relative; }
        .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem; letter-spacing: 0.05em; text-transform: uppercase; }
        .input-wrap { position: relative; display: flex; align-items: center; }
        .input-icon { position: absolute; left: 1.25rem; color: #64748b; font-size: 1rem; transition: 0.3s; }
        
        .form-input {
            width: 100%; bg: transparent;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 1rem 1rem 1rem 3rem;
            color: white; font-family: 'Outfit', sans-serif; font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            outline: none; background: rgba(30, 41, 59, 0.8);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
        }
        .form-input:focus + .input-icon { color: var(--primary); }
        .form-input::placeholder { color: #475569; }

        .eye-btn {
            position: absolute; right: 1rem; background: none; border: none;
            color: #64748b; cursor: pointer; font-size: 1rem; transition: 0.2s;
        }
        .eye-btn:hover { color: white; }

        .btn-submit {
            width: 100%; margin-top: 1rem;
            background: linear-gradient(135deg, var(--primary) 0%, #6d28d9 100%);
            color: white; border: none; border-radius: 12px;
            padding: 1.1rem; font-size: 1rem; font-weight: 700; font-family: 'Outfit', sans-serif;
            cursor: pointer; transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.4);
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            position: relative; overflow: hidden;
        }
        .btn-submit::after {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: rgba(255,255,255,0.1); transform: rotate(45deg); transition: 0.5s; opacity: 0;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 15px 25px -5px rgba(139, 92, 246, 0.6); }
        .btn-submit:hover::after { opacity: 1; transform: rotate(45deg) translateY(-20px); }
        
        .alert-error {
            background: rgba(244, 63, 94, 0.1); border: 1px solid rgba(244, 63, 94, 0.2);
            color: #fb7185; padding: 1rem; border-radius: 12px; font-size: 0.85rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
        @keyframes shake { 10%, 90% { transform: translate3d(-1px, 0, 0); } 20%, 80% { transform: translate3d(2px, 0, 0); } 30%, 50%, 70% { transform: translate3d(-4px, 0, 0); } 40%, 60% { transform: translate3d(4px, 0, 0); } }

        .sys-footer { text-align: center; margin-top: 2rem; font-size: 0.75rem; color: #475569; position: relative; z-index: 10;}
    </style>
</head>
<body>

    <!-- Environment details -->
    <div class="bg-mesh"></div>
    <div class="particles" id="p-container"></div>

    <div class="login-wrapper">
        <div class="glass-panel">
            <div class="brand-sect">
                <img src="<?= BASE_URL ?>assets/ASCA_logo.png" alt="ASCA" style="width:76px;height:76px;border-radius:20px;object-fit:cover;margin:0 auto 1rem;display:block;box-shadow:0 12px 28px rgba(139,92,246,.4)">
                <h1 class="brand-title">ASCA CRM</h1>
                <div class="brand-subtitle">Association of Computer Application</div>
            </div>

            <?php if (!empty($error_message)): ?>
                <div class="alert-error">
                    <i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" id="auth-form">
                <div class="form-group">
                    <label class="form-label">System Identify (Username)</label>
                    <div class="input-wrap">
                        <input type="text" name="username" class="form-input" placeholder="Enter Username" required autocomplete="username">
                        <i class="fas fa-user-astronaut input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Security Key (Password)</label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="pass-field" class="form-input" placeholder="••••••••••••" required autocomplete="current-password" style="padding-right: 3rem;">
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" class="eye-btn" onclick="document.getElementById('pass-field').type = document.getElementById('pass-field').type === 'password' ? 'text' : 'password'; this.querySelector('i').classList.toggle('fa-eye'); this.querySelector('i').classList.toggle('fa-eye-slash');"><i class="fas fa-eye"></i></button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submit-btn">
                    <span>Initialize Session</span> <i class="fas fa-arrow-right-to-bracket"></i>
                </button>
            </form>
        </div>
        
        <div class="sys-footer">
            <?= date('Y') ?> &copy; All Rights Reserved. | Designed &amp; Developed By Web-Team, GASCKK
        </div>
    </div>

    <script>
        // Form submit state
        document.getElementById('auth-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Authenticating...';
            btn.style.opacity = '0.8';
            btn.style.pointerEvents = 'none';
        });

        // Ambient particles
        const container = document.getElementById('p-container');
        for(let i=0; i<30; i++) {
            let p = document.createElement('div');
            p.className = 'particle';
            p.style.left = Math.random() * 100 + 'vw';
            p.style.width = p.style.height = (Math.random() * 3 + 1) + 'px';
            p.style.animationDuration = (Math.random() * 10 + 10) + 's';
            p.style.animationDelay = (Math.random() * 5) + 's';
            container.appendChild(p);
        }
    </script>
</body>
</html>