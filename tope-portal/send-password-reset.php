<?php

$email = $_POST["email_username"];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 15);

$mysqli  = require __DIR__ . "/config.php";