<?php
// setup_seed.php
require_once __DIR__ . '/config.php';
$exists = $pdo->query("SELECT id FROM users WHERE role='superadmin' LIMIT 1")->fetch();
if ($exists){
    echo \"Superadmin exists\\n\"; exit;
}




$pw = password_hash('change_me_123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,is_active) VALUES (:n,:e,:p,'superadmin',1)");
$stmt->execute(['n'=>'Super Admin','e'=>'admin@tope.local','p'=>$pw]);
echo \"Superadmin created: admin@tope.local / change_me_123\\n\";
