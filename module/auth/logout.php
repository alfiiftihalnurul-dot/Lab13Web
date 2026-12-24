
<?php

require_once __DIR__ . '/../../class/Auth.php';

Auth::logout();

header('Location: login.php');
exit;
