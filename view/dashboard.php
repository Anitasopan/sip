<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - SIP Tracker</title>
  <link rel="stylesheet" href="../css/register.css">
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div class="logo"><span>🌱</span> SIP Tracker</div>
      <nav>
        <a href="#" class="active">🏠 Dashboard</a>
        <a href="#">➕ Add SIP </a>
        <a href="#">📋 My SIPs </a>
        <a href="#">📊 Reports</a>
        <a href="#">🧮 SIP Calculator</a>
        <a href="#">👤 Profile</a>
        <a href="#">🚪 Logout</a>
      </nav>
    </aside>

    <main class="main">
      <header class="topbar">
        <span aria-hidden="true">☰</span>
        <div class="user">🔔 <div class="avatar">A</div> Anita Jagadale</div>
      </header>

      <section class="welcome">
        <div>
          <h1>Welcome, Anita!</h1>
          <p>Build wealth, one SIP at a time.</p>
        </div>
        <div class="quote">The best time to plant a tree was 20 years ago. The second best time is now.</div>
      </section>

      <section class="stats">
        <div class="stat s-green">
          <div class="ico">💰</div>
          <div><small>Total Investment</small><strong>₹ 60,000</strong></div>
        </div>
        <div class="stat s-blue">
          <div class="ico">📈</div>
          <div><small>Current Value</small><strong>₹ 72,340</strong></div>
        </div>
        <div class="stat s-purple">
          <div class="ico">🏆</div>
          <div><small>Total Gain</small><strong>₹ 12,340</strong><em>(20.57%)</em></div>
        </div>
      </section>

      <section class="grid2">
        <div class="card">
          <h3>Portfolio Overview</h3>
          <div class="overview">
            <div class="donut"><div>3 SIPs</div></div>
            <ul class="legend">
              <li><span class="dot" style="background:#2f6fed"></span> HDFC Flexi Cap <b>42%</b></li>
              <li><span class="dot" style="background:#1fae6b"></span> SBI Bluechip <b>34%</b></li>
              <li><span class="dot" style="background:#f5a623"></span> DSP Equity <b>24%</b></li>
            </ul>
          </div>
        </div>

        <div class="card">
          <h3>Recent SIPs</h3>
          <div class="sip">
            <div class="fund-ico">🏦</div>
            <div><strong>HDFC Flexi Cap Fund</strong><small>₹ 5,000 / month</small></div>
            <span class="badge">Active</span>
          </div>
          <div class="sip">
            <div class="fund-ico">🛡️</div>
            <div><strong>SBI Bluechip Fund</strong><small>₹ 3,000 / month</small></div>
            <span class="badge">Active</span>
          </div>
          <div class="sip">
            <div class="fund-ico">☀️</div>
            <div><strong>DSP Equity Fund </strong><small>₹ 2,000 / month</small></div>
            <span class="badge">Active</span>
          </div>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
