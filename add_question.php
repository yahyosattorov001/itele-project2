<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}
require __DIR__ . "/../config/db.php";

$exam_id = (int)($_GET["exam_id"] ?? 0);
if ($exam_id <= 0) {
    die("Exam ID noto‘g‘ri!");
}

$success = isset($_GET["saved"]);
$error = "";

// Exam title
$stmtT = $conn->prepare("SELECT title FROM exams WHERE id=?");
$stmtT->bind_param("i", $exam_id);
$stmtT->execute();
$resT = $stmtT->get_result();
$examRow = $resT->fetch_assoc();
$stmtT->close();
$examTitle = $examRow["title"] ?? "Test";

// Save
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $question = trim($_POST["question"] ?? "");
    $a = trim($_POST["a"] ?? "");
    $b = trim($_POST["b"] ?? "");
    $c = trim($_POST["c"] ?? "");
    $d = trim($_POST["d"] ?? "");
    $correct = $_POST["correct"] ?? "A"; // A/B/C/D

    if ($question === "" || $a === "" || $b === "" || $c === "" || $d === "") {
        $error = "Iltimos savol va hamma variantlarni to‘ldiring!";
    } else {
        // 1) Insert question
        $stmtQ = $conn->prepare("INSERT INTO exam_questions (exam_id, question_text) VALUES (?, ?)");
        $stmtQ->bind_param("is", $exam_id, $question);
        $stmtQ->execute();
        $question_id = $stmtQ->insert_id;
        $stmtQ->close();

        // 2) Insert options
        $opts = [
            "A" => $a,
            "B" => $b,
            "C" => $c,
            "D" => $d,
        ];

        $stmtO = $conn->prepare("INSERT INTO exam_options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
        foreach ($opts as $key => $text) {
            $isCorrect = ($key === $correct) ? 1 : 0;
            $stmtO->bind_param("isi", $question_id, $text, $isCorrect);
            $stmtO->execute();
        }
        $stmtO->close();

        header("Location: /itele/admin/add_question.php?exam_id={$exam_id}&saved=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Savol qo‘shish</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{
  --card:#ffffffcc; --text:#0f172a; --muted:#475569; --ring:rgba(99,102,241,.25);
}
body{
  background: radial-gradient(1200px 700px at 10% 10%, rgba(14,165,233,.25), transparent 60%),
              radial-gradient(1000px 600px at 90% 20%, rgba(99,102,241,.25), transparent 55%),
              linear-gradient(135deg, #f8fafc, #eef2ff);
  color: var(--text);
  min-height:100vh;
}
.topbar{
  background: linear-gradient(135deg, rgba(14,165,233,.92), rgba(99,102,241,.92));
  border-bottom:1px solid rgba(255,255,255,.25);
  backdrop-filter: blur(10px);
}
.glass{
  background: var(--card);
  border: 1px solid rgba(255,255,255,.35);
  backdrop-filter: blur(10px);
  box-shadow:0 10px 30px rgba(2,6,23,.10);
  border-radius:18px;
}
.muted{ color:var(--muted); }
.btn-fancy{ border-radius:14px; box-shadow:0 10px 22px rgba(2,6,23,.12); }
.btn-fancy:focus{ box-shadow:0 0 0 .25rem var(--ring); }
.input-glass{
  background: rgba(255,255,255,.65);
  border: 1px solid rgba(142, 142, 142, 0.45);
  border-radius: 14px;
}
.option-row{
  display:grid;
  grid-template-columns: 44px 1fr 130px;
  gap: 10px;
  align-items:center;
}
@media (max-width: 576px){
  .option-row{ grid-template-columns: 44px 1fr; }
  .option-row .correct-box{ grid-column: 1 / -1; }
}
.correct-pill{
  display:flex;
  gap:10px;
  align-items:center;
  padding: 10px 12px;
  border-radius: 14px;
  border: 1px solid rgba(15,23,42,.10);
  background: rgba(255,255,255,.50);
}
</style>
</head>
<body>

<div class="topbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="text-white">
      <div class="fw-semibold" style="font-size:1.05rem;">➕ Savol qo‘shish</div>
      <div class="small" style="opacity:.9;">
        Test: <b><?= htmlspecialchars($examTitle) ?></b> (ID: <?= $exam_id ?>)
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="/itele/admin/exams.php" class="btn btn-light btn-sm btn-fancy">Testlar</a>
      <a href="/itele/logout.php" class="btn btn-light btn-sm btn-fancy">Logout</a>
    </div>
  </div>
</div>

<div class="container my-4">

  <?php if($success): ?>
    <div class="alert alert-success glass p-3">✅ Savol saqlandi!</div>
  <?php endif; ?>

  <?php if($error): ?>
    <div class="alert alert-danger glass p-3"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="glass p-4 p-md-5">
    <form method="POST" class="vstack gap-3">

      <div>
        <label class="form-label fw-semibold">Savol matni</label>
        <textarea class="form-control input-glass" name="question" rows="3" placeholder="Savolni yozing..." required></textarea>
      </div>

      <div class="muted fw-semibold">Variantlar</div>

      <!-- A -->
      <div class="option-row">
        <div class="fw-semibold">A</div>
        <input class="form-control input-glass" name="a" placeholder="A varianti" required>
        <div class="correct-box correct-pill">
          <input class="form-check-input m-0" type="radio" name="correct" value="A" checked>
          <span class="muted">To‘g‘ri javob</span>
        </div>
      </div>

      <!-- B -->
      <div class="option-row">
        <div class="fw-semibold">B</div>
        <input class="form-control input-glass" name="b" placeholder="B varianti" required>
        <div class="correct-box correct-pill">
          <input class="form-check-input m-0" type="radio" name="correct" value="B">
          <span class="muted">To‘g‘ri javob</span>
        </div>
      </div>

      <!-- C -->
      <div class="option-row">
        <div class="fw-semibold">C</div>
        <input class="form-control input-glass" name="c" placeholder="C varianti" required>
        <div class="correct-box correct-pill">
          <input class="form-check-input m-0" type="radio" name="correct" value="C">
          <span class="muted">To‘g‘ri javob</span>
        </div>
      </div>

      <!-- D -->
      <div class="option-row">
        <div class="fw-semibold">D</div>
        <input class="form-control input-glass" name="d" placeholder="D varianti" required>
        <div class="correct-box correct-pill">
          <input class="form-check-input m-0" type="radio" name="correct" value="D">
          <span class="muted">To‘g‘ri javob</span>
        </div>
      </div>

      <div class="d-flex gap-2 mt-2">
        <button class="btn btn-primary btn-fancy" type="submit">💾 Saqlash</button>
        <a class="btn btn-outline-secondary btn-fancy" href="/itele/admin/exams.php">⬅ Orqaga</a>
      </div>

      <div class="muted small">
        Eslatma: To‘g‘ri javobni (A/B/C/D) radio bilan tanlang.
      </div>
    </form>
  </div>

</div>

<script>
const saved = localStorage.getItem("itele_theme");
if(saved && saved !== "default"){
  document.documentElement.setAttribute("data-theme", saved);
}
</script>

</body>
</html>