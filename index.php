<?php
require_once 'config.php';
if (is_logged_in()) header('Location: timeline.php');
else header('Location: login.php');
