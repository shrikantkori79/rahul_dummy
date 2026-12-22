<?php
// Hosting test page. Delete it from the server once you're done, because it shows server details.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$checks = [
    ['PHP 8 or newer',  version_compare(PHP_VERSION, '8.0.0', '>='), 'PHP ' . PHP_VERSION],
    ['MySQL (PDO)',     extension_loaded('pdo_mysql'), 'pdo_mysql'],
    ['cURL',            extension_loaded('curl'),      'curl'],
    ['OpenSSL',         extension_loaded('openssl'),   'openssl'],
    ['mbstring',        extension_loaded('mbstring'),  'mbstring'],
    ['GD images',       extension_loaded('gd'),        'gd'],
    ['HTTPS',           $isHttps,                      $isHttps ? 'Secure' : 'Not secure'],
    ['Folder writable', is_writable(__DIR__),          basename(__DIR__)],
];

// Optional database test: fill these in, or leave $dbName empty to skip.
$dbHost = 'localhost';
$dbName = '';
$dbUser = '';
$dbPass = '';
$db = ['Database', null, 'Not set up'];
if ($dbName !== '') {
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
        $db = ['Database', true, 'MySQL ' . $pdo->query('SELECT VERSION()')->fetchColumn()];
    } catch (Throwable $e) {
        $db = ['Database', false, 'Could not connect'];
    }
}
$checks[] = $db;

$passed = count(array_filter($checks, fn($c) => $c[1] === true));
$total  = count(array_filter($checks, fn($c) => $c[1] !== null));
$score  = $total ? round($passed / $total * 100) : 0;
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Hosting is live</title>
<style>
  :root { --ok:#34d399; --bad:#f87171; --skip:#94a3b8; --glass:rgba(255,255,255,.08); --line:rgba(255,255,255,.14); }
  * { box-sizing:border-box; margin:0; padding:0; }
  body {
    min-height:100vh; font-family:"Segoe UI",system-ui,sans-serif; color:#fff; overflow-x:hidden;
    background:linear-gradient(-45deg,#0f172a,#312e81,#6d28d9,#0e7490); background-size:400% 400%;
    animation:bg 16s ease infinite;
  }
  @keyframes bg { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }

  .orb { position:fixed; border-radius:50%; filter:blur(70px); opacity:.45; z-index:0; animation:float 14s ease-in-out infinite; }
  .orb.a { width:340px; height:340px; background:#ec4899; top:-80px; left:-60px; }
  .orb.b { width:420px; height:420px; background:#06b6d4; bottom:-120px; right:-100px; animation-delay:-5s; }
  .orb.c { width:260px; height:260px; background:#a78bfa; top:40%; left:60%; animation-delay:-9s; }
  @keyframes float { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(40px,-50px) scale(1.12)} }

  main { position:relative; z-index:1; max-width:980px; margin:auto; padding:70px 20px 50px; }

  .hero { text-align:center; animation:rise .9s ease both; }
  .badge { display:inline-flex; align-items:center; gap:8px; padding:7px 16px; border-radius:99px;
    background:var(--glass); border:1px solid var(--line); backdrop-filter:blur(10px); font-size:14px; }
  .dot { width:9px; height:9px; border-radius:50%; background:var(--ok); box-shadow:0 0 0 0 var(--ok); animation:pulse 1.8s infinite; }
  @keyframes pulse { 0%{box-shadow:0 0 0 0 rgba(52,211,153,.7)} 70%{box-shadow:0 0 0 12px rgba(52,211,153,0)} 100%{box-shadow:0 0 0 0 rgba(52,211,153,0)} }
  h1 { font-size:clamp(38px,7vw,68px); font-weight:800; margin:22px 0 10px; letter-spacing:-1px;
    background:linear-gradient(90deg,#fff,#c4b5fd,#67e8f9,#fff); background-size:300% auto;
    -webkit-background-clip:text; background-clip:text; color:transparent; animation:shine 6s linear infinite; }
  @keyframes shine { to { background-position:300% center; } }
  .sub { opacity:.8; font-size:17px; }

  .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin:44px 0 24px; }
  .stat, .check { background:var(--glass); border:1px solid var(--line); border-radius:18px; backdrop-filter:blur(14px);
    transition:transform .25s, border-color .25s; animation:rise .7s ease both; }
  .stat { padding:22px; display:flex; align-items:center; gap:18px; }
  .stat:hover, .check:hover { transform:translateY(-5px); border-color:rgba(255,255,255,.35); }
  .stat .label { font-size:13px; opacity:.7; text-transform:uppercase; letter-spacing:1px; }
  .stat .value { font-size:20px; font-weight:700; margin-top:4px; word-break:break-word; }

  .ring { --p:<?= (int)$score ?>; width:74px; height:74px; flex:none; border-radius:50%; display:grid; place-items:center;
    background:conic-gradient(var(--ok) calc(var(--p)*1%), rgba(255,255,255,.12) 0); animation:spin-in 1.4s ease both; }
  .ring span { width:58px; height:58px; border-radius:50%; background:#1e1b4b; display:grid; place-items:center; font-weight:800; }
  @keyframes spin-in { from { transform:rotate(-180deg) scale(.4); opacity:0; } }

  .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:14px; }
  .check { padding:18px 20px; display:flex; align-items:center; gap:14px; }
  .icon { width:38px; height:38px; flex:none; border-radius:12px; display:grid; place-items:center; font-weight:900; font-size:18px; }
  .ok  .icon { background:rgba(52,211,153,.18); color:var(--ok); }
  .bad .icon { background:rgba(248,113,113,.18); color:var(--bad); }
  .skip .icon { background:rgba(148,163,184,.18); color:var(--skip); }
  .check .name { font-weight:600; }
  .check .info { font-size:13px; opacity:.65; margin-top:2px; }

  footer { text-align:center; margin-top:40px; font-size:13px; opacity:.6; animation:rise 1s ease both .9s; }
  #clock { font-variant-numeric:tabular-nums; }
  @keyframes rise { from { opacity:0; transform:translateY(28px); } to { opacity:1; transform:none; } }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation:none !important; transition:none !important; } }
</style>
</head>
<body>
<div class="orb a"></div><div class="orb b"></div><div class="orb c"></div>
<main>
  <section class="hero">
    <span class="badge"><span class="dot"></span> Server online</span>
    <h1>Your hosting is live</h1>
    <p class="sub">PHP is running on <?= $e($_SERVER['HTTP_HOST'] ?? 'this server') ?></p>
  </section>

  <section class="stats">
    <div class="stat" style="animation-delay:.15s">
      <div class="ring"><span><?= (int)$score ?>%</span></div>
      <div><div class="label">Checks passed</div><div class="value"><?= $passed ?> of <?= $total ?></div></div>
    </div>
    <div class="stat" style="animation-delay:.25s">
      <div><div class="label">PHP version</div><div class="value"><?= $e(PHP_VERSION) ?></div></div>
    </div>
    <div class="stat" style="animation-delay:.35s">
      <div><div class="label">Web server</div><div class="value"><?= $e(explode(' ', $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown')[0]) ?></div></div>
    </div>
  </section>

  <section class="grid">
    <?php foreach ($checks as $i => [$name, $pass, $info]):
        $cls = $pass === null ? 'skip' : ($pass ? 'ok' : 'bad');
        $sym = $pass === null ? '–' : ($pass ? '✓' : '✕'); ?>
      <div class="check <?= $cls ?>" style="animation-delay:<?= number_format(.45 + $i * .07, 2) ?>s">
        <div class="icon"><?= $sym ?></div>
        <div><div class="name"><?= $e($name) ?></div><div class="info"><?= $e($info) ?></div></div>
      </div>
    <?php endforeach; ?>
  </section>

  <footer>
    Server time <?= $e(date('d M Y, H:i:s T')) ?> &middot; Your time <span id="clock"></span>
  </footer>
</main>
<script>
  const c = document.getElementById('clock');
  const tick = () => c.textContent = new Date().toLocaleTimeString();
  tick(); setInterval(tick, 1000);
</script>
</body>
</html>
