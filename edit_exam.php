<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}

require __DIR__ . "/../config/db.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Test topilmadi!");

$stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $duration = (int)$_POST["duration"];

    $stmt = $conn->prepare("UPDATE exams SET title=?, duration=? WHERE id=?");
    $stmt->bind_param("sii", $title, $duration, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: /itele/admin/exams.php");
    exit;
}
?>

<h2>✏ Testni tahrirlash</h2>

<form method="POST">
    <input type="text" name="title" value="<?php echo htmlspecialchars($exam["title"]); ?>" required><br><br>
    <input type="number" name="duration" value="<?php echo $exam["duration"]; ?>" required><br><br>
    <button type="submit">Saqlash</button>
</form>

<p><a href="/itele/admin/exams.php">⬅ Orqaga</a></p>