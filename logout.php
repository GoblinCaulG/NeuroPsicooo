<?php
require_once 'includes/funcoes.php';

$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
