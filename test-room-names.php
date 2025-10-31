<?php
require_once 'config.php';
$pdo = $GLOBALS['pdo'];

$stmt = $pdo->query("
    SELECT rt.id, rt.name as default_name, rtt.name as trans_name, rtt.language_code
    FROM room_types rt
    LEFT JOIN room_type_translations rtt ON rt.id = rtt.room_type_id
    WHERE rt.featured_image NOT LIKE '%placeholder%'
");
$data = $stmt->fetchAll();

echo "<pre>";
print_r($data);
echo "</pre>";
?>