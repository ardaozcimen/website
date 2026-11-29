<?php
require 'db.php';
$stmt = $db->query('SELECT * FROM admins');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
