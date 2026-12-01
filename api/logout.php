<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_post_csrf();
unset($_SESSION['guest_id']);
session_regenerate_id(true);
json_out(['success' => true, 'csrf' => csrf_token()]);
