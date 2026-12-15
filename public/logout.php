<?php
require __DIR__ . '/../app/lib.php';
session_destroy();
header('Location: login.php');
