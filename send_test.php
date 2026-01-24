<?php
require 'includes/email_config.php';

$sender = new EmailSender();
$result = $sender->send2FACode('peraltaalex229@gmail.com', 'Alex', '123456');

var_dump($result);