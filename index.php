<?php
require_once __DIR__ . '/functions.php';
if (current_user()) {
    header('Location: dashboard.php');
} else {
    header('Location: Login.php');
}
exit;
