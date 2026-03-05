<?php
require_once 'includes/db.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'surveys.php');
}

$error = '';
$success = '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email    = clean($_POST['email']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['user_id']  = $result['id'];
            $_SESSION['username'] = $result['username'];
            $_SESSION['role']     = $result['role'];
            redirect($result['role'] === 'admin' ? 'admin/dashboard.php' : 'surveys.php');
        } else {
            $error = "Invalid email or password.";
        }
    }

    if (isset($_POST['register'])) {
        $username = clean($_POST['username']);
        $email    = clean($_POST['email']);
        $password = $_POST['password'];
        $confirm  = $_POST['confirm_password'];

        if (strlen($password) < 6) {
            $error = "Password must be at least 6 characters.";
        } elseif ($password !== $confirm) {
            $error = "Passwords do not match.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hash);
            if ($stmt->execute()) {
                $success = "Account created! You can now log in.";
                $mode = 'login';
            } else {
                $error = "Email or username already exists.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Survey System – Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy:   #0F1B35;
    --teal:   #0D9488;
    --teal2:  #14B8A6;
    --cream:  #F8F5EF;
    --white:  #FFFFFF;
    --gray:   #6B7280;
    --light:  #E5E7EB;
    --danger: #EF4444;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background-image: radial-gradient(ellipse at 20% 50%, #0D944830 0%, transparent 60%),
                      radial-gradient(ellipse at 80% 20%, #14B8A620 0%, transparent 50%);
  }

  .card {
    background: var(--cream);
    border-radius: 20px;
    width: 100%;
    max-width: 440px;
    padding: 3rem 2.5rem;
    box-shadow: 0 25px 60px rgba(0,0,0,0.4);
    animation: slideUp 0.5s ease;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 2rem;
  }

  .logo-icon {
    width: 42px; height: 42px;
    background: var(--teal);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
  }

  .logo h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.4rem;
    color: var(--navy);
    line-height: 1.1;
  }

  .logo span { font-size: 0.75rem; color: var(--gray); font-weight: 400; display: block; }

  .tabs {
    display: flex;
    background: var(--light);
    border-radius: 12px;
    padding: 4px;
    margin-bottom: 2rem;
  }

  .tab {
    flex: 1; text-align: center;
    padding: 0.6rem;
    border-radius: 9px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    color: var(--gray);
    text-decoration: none;
    transition: all 0.2s;
  }

  .tab.active {
    background: var(--white);
    color: var(--navy);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }

  .form-group { margin-bottom: 1.2rem; }

  label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--navy);
    margin-bottom: 0.4rem;
  }

  input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid var(--light);
    border-radius: 10px;
    font-family: inherit;
    font-size: 0.95rem;
    background: var(--white);
    color: var(--navy);
    transition: border-color 0.2s;
  }

  input:focus { outline: none; border-color: var(--teal); }

  .btn {
    width: 100%;
    padding: 0.85rem;
    background: var(--teal);
    color: white;
    border: none;
    border-radius: 10px;
    font-family: inherit;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
    margin-top: 0.5rem;
  }

  .btn:hover { background: var(--teal2); }
  .btn:active { transform: scale(0.98); }

  .alert {
    padding: 0.8rem 1rem;
    border-radius: 10px;
    font-size: 0.9rem;
    margin-bottom: 1.2rem;
  }

  .alert-error   { background: #FEE2E2; color: #991B1B; }
  .alert-success { background: #D1FAE5; color: #065F46; }

  .hint {
    font-size: 0.8rem;
    color: var(--gray);
    text-align: center;
    margin-top: 1.2rem;
  }
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <div class="logo-icon">📋</div>
    <h1>SurveyPro <span>Online Survey System</span></h1>
  </div>

  <div class="tabs">
    <a href="?mode=login"    class="tab <?= $mode==='login'    ? 'active' : '' ?>">Login</a>
    <a href="?mode=register" class="tab <?= $mode==='register' ? 'active' : '' ?>">Register</a>
  </div>

  <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

  <?php if ($mode === 'login'): ?>
  <form method="POST">
    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" placeholder="you@example.com" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" name="login" class="btn">Sign In →</button>
  </form>
  <p class="hint">Admin login: admin@survey.com / password</p>

  <?php else: ?>
  <form method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="yourname" required>
    </div>
    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" placeholder="you@example.com" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Min. 6 characters" required>
    </div>
    <div class="form-group">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" placeholder="Repeat password" required>
    </div>
    <button type="submit" name="register" class="btn">Create Account →</button>
  </form>
  <?php endif; ?>
</div>
</body>
</html>
