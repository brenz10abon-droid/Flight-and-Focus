<?php

require_once 'config.php';

unset($_SESSION['owner']);

header('Location: owner-login.php');
exit;

?>