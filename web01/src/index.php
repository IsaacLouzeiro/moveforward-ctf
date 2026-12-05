<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>NetTools :: Network Diagnostics</title>
  <style>
    body { font-family: monospace; background:#0f1115; color:#cdd6f4; max-width:720px; margin:40px auto; }
    h1 { color:#89b4fa; }
    input,button { font-family:monospace; padding:6px; }
    input { width:380px; background:#1e1e2e; color:#cdd6f4; border:1px solid #45475a; }
    button { background:#89b4fa; border:0; cursor:pointer; }
    pre { background:#1e1e2e; padding:12px; border:1px solid #45475a; white-space:pre-wrap; }
    .hint { color:#6c7086; font-size:12px; }
    footer { margin-top:48px; color:#45475a; font-size:11px; text-align:center; }
    footer a { color:#585b70; text-decoration:none; }
  </style>
</head>
<body>
  <h1>NetTools &mdash; Network Diagnostics (web01)</h1>
  <p class="hint">Internal infra utility. Enter a host to test connectivity.</p>

  <form method="get" autocomplete="off">
    <input type="text" name="host" placeholder="e.g. 127.0.0.1" autocomplete="off" spellcheck="false" value="<?php echo isset($_GET['host']) ? htmlspecialchars($_GET['host']) : ''; ?>">
    <button type="submit">Ping</button>
  </form>

<?php
// ================================================================
// INTENTIONALLY VULNERABLE (CTF): command injection via $_GET['host']
// User input is concatenated straight into a shell command.
//   e.g.   127.0.0.1; id
// ================================================================
if (isset($_GET['host']) && $_GET['host'] !== '') {
    $host = $_GET['host'];
    echo "<pre>";
    system("ping -c 1 -W 1 " . $host . " 2>&1");
    echo "</pre>";
}
?>
  <p class="hint">v1.2 &mdash; infra-team. Config under ./.config/ (restricted).</p>

  <footer>
    NetTools &middot; maintained by <a href="#">louzeir0x</a>
  </footer>
</body>
</html>
