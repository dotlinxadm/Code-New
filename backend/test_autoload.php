<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require '/Applications/XAMPP/xamppfiles/htdocs/MovingBazar/api/phpMailer/vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
$mail = new PHPMailer(true);
echo "PHPMailer loaded successfully\n";
