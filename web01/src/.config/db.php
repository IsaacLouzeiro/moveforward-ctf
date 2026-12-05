<?php
// Integration config - internal app (app02)
// NOTE (infra hardening): after the last incident the plaintext creds were
// pulled out of this file and moved into root's credential vault.
// The deploy automation now reads them from there.
//
// If you need the app02 jump-host creds, you'll have to get them from root.
// (ops tip: check what the web user is allowed to run with sudo -l)

$APP02_HOST = 'app02.internal';   // internal network only
$DB_NOTE = 'db03 only accepts local connections. Tunnel through app02.';
?>
