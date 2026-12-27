<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "OPTIONS") {
    http_response_code(200);
    exit;
}

$dataFile = __DIR__ . "/students_data.json";

if (!file_exists($dataFile)) {
    $initialStudents = [
        ["id" => 1, "name" => "ABIDOV XUSAN AKMALOVICH", "score" => 62, "status" => "Qoniqarli"],
        ["id" => 2, "name" => "ANVAROV AZIZBEK ILHOM O‘G‘LI", "score" => 62, "status" => "Qoniqarli"],
        ["id" => 3, "name" => "ASHIROV ALIMARDON SIROJIDDIN O‘G‘LI", "score" => 90, "status" => "A'lo"],
        ["id" => 4, "name" => "BEGNAYEVA E’ZOZA ZOKIR QIZI", "score" => 82, "status" => "Yaxshi"],
        ["id" => 5, "name" => "ISMOILOV IBROXIM ISROIL O‘G‘LI", "score" => 92, "status" => "A'lo"],
        ["id" => 6, "name" => "MAMARAJABOV JAVOHIR RAFIQ O‘G‘LI", "score" => 62, "status" => "Qoniqarli"],
        ["id" => 7, "name" => "MURODULLAYEVA SURAYYO RASHID QIZI", "score" => 72, "status" => "Yaxshi"],
        ["id" => 8, "name" => "QAHHOROV ABDULAZIZ ABDULLA O‘G‘LI", "score" => 72, "status" => "Yaxshi"],
        ["id" => 9, "name" => "RO‘ZIMURODOV OTAMUROD ZAFAR O‘G‘LI", "score" => 62, "status" => "Qoniqarli"],
        ["id" => 10, "name" => "SAFAROVA SARVARA DILSHOD QIZI", "score" => 92, "status" => "A'lo"],
        ["id" => 11, "name" => "XATAMOV FAXRIDDIN NURSOAT O‘G‘LI", "score" => 87, "status" => "A'lo"]
    ];
    file_put_contents($dataFile, json_encode($initialStudents, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function readStudents($file) {
    $raw = file_get_contents($file);
    $list = json_decode($raw, true);
    return is_array($list) ? $list : [];
}

function writeStudents($file, $list) {
    file_put_contents($file, json_encode(array_values($list), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function calcStatus($score) {
    if ($score >= 86) return "A'lo";
    if ($score >= 71) return "Yaxshi";
    if ($score >= 56) return "Qoniqarli";
    return "Qoniqarsiz";
}

$students = readStudents($dataFile);

// 1. GET: Talabalar ro'yxatini olish (ixtiyoriy ?search= parametri bilan)
if ($method === "GET") {
    $search = isset($_GET["search"]) ? mb_strtolower(trim($_GET["search"]), "UTF-8") : "";
    if ($search !== "") {
        $students = array_values(array_filter($students, function ($s) use ($search) {
            return mb_strpos(mb_strtolower($s["name"], "UTF-8"), $search) !== false;
        }));
    }
    http_response_code(200);
    echo json_encode([
        "status" => 200,
        "message" => "Talabalar ro'yxati yuklandi (GET)",
        "students" => $students
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
if (!is_array($input)) {
    $input = [];
}

// 2. POST: Yangi talaba qo'shish
if ($method === "POST") {
    $name = isset($input["name"]) ? trim($input["name"]) : "";
    $score = isset($input["score"]) && $input["score"] !== "" ? (int)$input["score"] : -1;

    if ($name === "" || $score < 0 || $score > 100) {
        http_response_code(400);
        echo json_encode(["error" => "Ism va 0-100 oralig'idagi ballni kiriting"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $maxId = 0;
    foreach ($students as $s) {
        if ((int)$s["id"] > $maxId) {
            $maxId = (int)$s["id"];
        }
    }

    $newStudent = [
        "id" => $maxId + 1,
        "name" => mb_strtoupper($name, "UTF-8"),
        "score" => $score,
        "status" => calcStatus($score)
    ];

    $students[] = $newStudent;
    writeStudents($dataFile, $students);

    http_response_code(201);
    echo json_encode([
        "message" => "Yangi talaba qo'shildi (POST)",
        "student" => $newStudent,
        "students" => $students
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 3. PUT: Mavjud talaba ma'lumotini yangilash (?id=1 yoki body ichida id)
if ($method === "PUT") {
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($input["id"]) ? (int)$input["id"] : 0);
    $name = isset($input["name"]) ? trim($input["name"]) : "";
    $score = isset($input["score"]) && $input["score"] !== "" ? (int)$input["score"] : -1;

    if ($id <= 0 || $name === "" || $score < 0 || $score > 100) {
        http_response_code(400);
        echo json_encode(["error" => "Yangilash uchun to'g'ri ID, ism va 0-100 ball kiriting"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $found = false;
    foreach ($students as &$s) {
        if ((int)$s["id"] === $id) {
            $s["name"] = mb_strtoupper($name, "UTF-8");
            $s["score"] = $score;
            $s["status"] = calcStatus($score);
            $found = true;
            break;
        }
    }
    unset($s);

    if (!$found) {
        http_response_code(404);
        echo json_encode(["error" => "Bunday ID li talaba topilmadi"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    writeStudents($dataFile, $students);
    http_response_code(200);
    echo json_encode([
        "message" => "Talaba ma'lumoti yangilandi (PUT)",
        "students" => $students
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// 4. DELETE: Talabani o'chirish (?id=1 yoki body ichida id)
if ($method === "DELETE") {
    $id = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($input["id"]) ? (int)$input["id"] : 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(["error" => "O'chirish uchun talaba ID si kerak"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $beforeCount = count($students);
    $students = array_values(array_filter($students, function ($s) use ($id) {
        return (int)$s["id"] !== $id;
    }));

    if (count($students) === $beforeCount) {
        http_response_code(404);
        echo json_encode(["error" => "Bunday ID li talaba topilmadi"], JSON_UNESCAPED_UNICODE);
        exit;
    }

    writeStudents($dataFile, $students);
    http_response_code(200);
    echo json_encode([
        "message" => "Talaba o'chirildi (DELETE)",
        "students" => $students
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(["error" => "HTTP metod qo'llab-quvvatlanmaydi"], JSON_UNESCAPED_UNICODE);