<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}

require __DIR__ . "/../config/db.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: /itele/admin/exams.php");
    exit;
}

// Avval savollarni o‘chiramiz
$conn->query("DELETE FROM exam_options 
              WHERE question_id IN (
                SELECT id FROM exam_questions WHERE exam_id = $id
              )");

$conn->query("DELETE FROM exam_questions WHERE exam_id = $id");
$conn->query("DELETE FROM exam_results WHERE exam_id = $id");
$conn->query("DELETE FROM exam_sessions WHERE exam_id = $id");

// Oxirida testni o‘chiramiz
$conn->query("DELETE FROM exams WHERE id = $id");

header("Location: /itele/admin/exams.php");
exit;