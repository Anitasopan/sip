

<?php
require_once __DIR__ . '/../config/config.php';
//require_once '../config/config.php';
//$lp = '/config/config.php';
//print_r($lp);die();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | SIP Tracker</title>

<!-- Bootstrap 5 + Bootstrap Icons (CDN, needs internet) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
  /* only the small things Bootstrap does not give us */
  :root { --sip-green:#0e6b45; --sip-dark:#0a4a31; }
  body { background:#eef2f0; }
  .login-card { max-width:880px; min-height:480px; }
  .left-panel { background:linear-gradient(170deg,#0c5a3b,#093f2a); }
  .tick { width:17px; height:17px; border-radius:50%; background:#2fae6c; font-size:11px; }
  .btn-sip { background:var(--sip-green); border-color:var(--sip-green); color:#fff; }
  .btn-sip:hover { background:var(--sip-dark); border-color:var(--sip-dark); color:#fff; }
  .text-sip { color:var(--sip-green); }
  .form-check-input:checked { background-color:var(--sip-green); border-color:var(--sip-green); }
  .form-control:focus { border-color:var(--sip-green); box-shadow:0 0 0 .2rem #e3f1ea; }
  .input-group-text { background:#fff; color:#7a8a82; }
  .art { width:130px; height:130px; }
</style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

<div class="login-card container bg-white border rounded overflow-hidden p-0">
  <div class="row g-0">

    <!-- LEFT PANEL (hidden text spacing adjusts on mobile) -->
    <div class="col-md-5 left-panel text-white p-4">
      <div class="d-flex align-items-center gap-2 fw-bold fs-5">
        <i class="bi bi-flower1" style="color:#3ddc84"></i> SIP Tracker
      </div>

      <!-- coin jar with plant -->
      <svg class="art d-block my-3 ms-3" viewBox="0 0 130 130">
        <ellipse cx="38" cy="58" rx="16" ry="6" fill="#2f9b63" transform="rotate(-35 38 58)"/>
        <ellipse cx="94" cy="52" rx="16" ry="6" fill="#2f9b63" transform="rotate(35 94 52)"/>
        <path d="M66 62 V28" stroke="#5fd58c" stroke-width="4" stroke-linecap="round"/>
        <ellipse cx="54" cy="32" rx="14" ry="6.5" fill="#6fe09a" transform="rotate(-30 54 32)"/>
        <ellipse cx="80" cy="24" rx="14" ry="6.5" fill="#4cc77d" transform="rotate(30 80 24)"/>
        <rect x="40" y="60" width="52" height="8" rx="3" fill="#c98a1a"/>
        <path d="M44 68 H88 V104 Q88 114 78 114 H54 Q44 114 44 104 Z" fill="#f5bf4f"/>
        <circle cx="66" cy="90" r="14" fill="#ffd87a" stroke="#c98a1a" stroke-width="2"/>
        <text x="66" y="96" text-anchor="middle" font-size="16" font-weight="700" fill="#a86d0c" font-family="Arial">₹</text>
      </svg>

      <h2 class="fw-bold mb-2">Small Steps<br>Big Dreams</h2>
      <p class="small mb-3" style="color:#cfe3d8; max-width:220px">
        Start your investment journey today and build a secure future.
      </p>

      <ul class="list-unstyled small mb-0">
        <li class="d-flex align-items-center gap-2 mb-2"><span class="tick d-flex align-items-center justify-content-center"><i class="bi bi-check"></i></span> Track your SIPs</li>
        <li class="d-flex align-items-center gap-2 mb-2"><span class="tick d-flex align-items-center justify-content-center"><i class="bi bi-check"></i></span> Calculate future value</li>
        <li class="d-flex align-items-center gap-2"><span class="tick d-flex align-items-center justify-content-center"><i class="bi bi-check"></i></span> Get detailed reports</li>
      </ul>
    </div>

    <!-- RIGHT PANEL (form) -->
    <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">
      <h1 class="h4 fw-bold mb-1">Login to Your Account</h1>
      <p class="text-secondary small mb-4">Welcome back! Please login to continue.</p>

      <form action="#" method="post">
        <!-- email -->
        <div class="input-group mb-3">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control py-2 login-name" name="email" placeholder="Enter your email address" required>
        </div>

        <!-- password + eye button -->
        <div class="input-group mb-3">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" id="pw" class="form-control py-2 login-pass" name="password" placeholder="Enter your password" required>
          <button class="btn btn-outline-secondary" type="button" id="togglePw"><i class="bi bi-eye"></i></button>
        </div>

        <!-- remember + forgot -->
        <div class="d-flex justify-content-between align-items-center small mb-4">
          <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <a href="#" class="text-sip fw-bold text-decoration-none">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-sip w-100 py-2 fw-semibold login-submit">Login</button>
      </form>

      <p class="text-center text-secondary small mt-4 mb-0">
        Don’t have an account? <a href="register.php" class="text-sip fw-bold text-decoration-none">Register</a>
      </p>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // show / hide password
  document.getElementById('togglePw').addEventListener('click', function () {
    var pw = document.getElementById('pw');
    pw.type = pw.type === 'password' ? 'text' : 'password';
    this.querySelector('i').className = pw.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
  });
</script>
<script src="../js/login.js"></script>
<script>

    $(function() {
        //e.preventDefault();
        /* console.log("1");
        var email = $(".login-name").val().trim();
        var password = $(".login-pass").val().trim();
        if (email === "") {
            console.log("4");
            return false;
        }
         if (password === "") {
            console.log("2");
            return false;
        }
        if (email === "" && password === "") {
            console.log("3");
            return false;
        }
        if (email !== ""  && password !== "") {
            console.log( "Both fields are filled. Proceeding with login.");
            loginSubmit();
        } */ 
    });

    
    
</script>
</body>
</html>
