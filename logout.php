<?php
/* Student Study Hub — logout.php: ends the session, returns home. */
session_start();
$_SESSION = [];
session_destroy();
header('Location: index.html');
exit;
