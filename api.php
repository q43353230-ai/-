<?php
// Allow any origin (لأي تطبيق أو موقع)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

// لو الطلب OPTIONS (preflight) رد بسرعة
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// أي endpoint سواء /connect/67 أو /أي_حاجة
// أي طريقة GET أو POST أو حتى فاضية

// الرد الثابت زي ما طلبت بالضبط
$response = [
    "status" => true,
    "data" => [
        "EXP" => "2036-04-12 22:15:11",
        "token" => "b4d1dca2a639fbfe42816734b3e54eb1",
        "lib_url" => "https://panel-mod.store/download?key=TG-BAPEMOD-3DAY",
        "Online" => "true",
        "Bullet" => "false",
        "Aimbot" => "false",
        "Memory" => "false",
        "Esp" => "false",
        "SilentAim" => "false",
        "item" => "false",
        "Setting" => "false",
        "ModName" => "طارق محمد",
        "ftext" => "Djsjxb",
        "status" => "Safe",
        "rng" => rand(1000000000, 1999999999) // رقم عشوائي زي ما هم عاملين
    ]
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
