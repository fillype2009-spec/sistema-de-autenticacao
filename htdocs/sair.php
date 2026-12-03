<?php
require 'conecta.php';

session_destroy();
header('Location: index.php');
exit;
