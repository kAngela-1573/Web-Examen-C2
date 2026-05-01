<?php
session_start();
session_destroy();
header('Location: /Web-Examen-C2_GRUPO1/index.php');
exit;