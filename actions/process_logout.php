<?php
session_start();
$_SESSION = [];
session_destroy();
header("Location: /web_project/home");
exit;
