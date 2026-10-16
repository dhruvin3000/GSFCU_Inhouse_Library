<?php
require_once 'config.php';
startSession();
$_SESSION = [];
session_destroy();
redirect('login_page.php');
