<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - SIP Tracker</title>
  <link rel="stylesheet" href="../css/register.css">
</head>
<body>
  <div class="auth">
    <aside class="auth-side">
      <div class="logo"><span>🌱</span> SIP Tracker</div>
      <div class="hero-emoji">📈</div>
      <h2>Join SIP Tracker</h2>
      <p>Create your account and start planning your financial goals.</p>
      <ul>
        <li>Track multiple SIPs </li>
        <li>Get growth reports</li>
        <li>Plan better for your future</li>
      </ul>
    </aside>

    <main class="auth-main">
      <div class="auth-card">
        <h1>Create your account</h1>
        <p class="sub">Fill in the details to get started.</p>

        <form action="#" method="post">
          <div class="field">
            <label for="name">Full name</label>
            <div class="input">👤 <input id="name" type="text" placeholder="Enter your full name" required></div>
          </div>
          <div class="field">
            <label for="email">Email address put</label>
            <div class="input">✉️ <input id="email" type="email" placeholder="Enter your email" required></div>
          </div>
          <div class="field">
            <label for="pass">Password</label>
            <div class="input">🔒 <input id="pass" type="password" placeholder="Enter your password" minlength="8" required></div>
          </div>
          <div class="field">
            <label for="confirm">Confirm password</label>
            <div class="input">🔒 <input id="confirm" type="password" placeholder="Confirm your password" minlength="8" required></div>
          </div>
          <button class="btn" type="submit">Register</button>
        </form>

        <p class="alt">Already have an account? <a href="#">Login</a></p>
      </div>
    </main>
  </div>
</body>
</html>
