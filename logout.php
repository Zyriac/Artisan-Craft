<?php
session_start();
session_unset();
session_destroy();
header("Location: Login2.html");
exit;
?>