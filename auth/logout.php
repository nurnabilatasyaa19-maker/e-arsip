<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();

session_unset();
session_destroy();

remember_me_forget($pdo);

header('Location: ../index.php');
exit;
