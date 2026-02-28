<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}
require __DIR__ . "/../config/db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $duration = (int)($_POST["duration"] ?? 120);
    $createdBy = (int)$_SESSION["user_id"];

    if ($title === "") {
        $error = "Test nomini kiriting!";
    } else {
        $stmt = $conn->prepare("INSERT INTO exams (title, duration, created_by) VALUES (?, ?, ?)");
        $stmt->bind_param("sii", $title, $duration, $createdBy);
        $stmt->execute();
        $stmt->close();

        header("Location: /itele/admin/exams.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Test yaratish</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{ --card:#ffffffcc; --text:#0f172a; --muted:#475569; --ring:rgba(99,102,241,.25); }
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
  border:1px solid rgba(255,255,255,.35);
  backdrop-filter: blur(10px);
  box-shadow:0 10px 30px rgba(2,6,23,.10);
  border-radius:18px;
}
.muted{ color:var(--muted); }
.btn-fancy{ border-radius:14px; box-shadow:0 10px 22px rgba(2,6,23,.12); }
.btn-fancy:focus{ box-shadow:0 0 0 .25rem var(--ring); }
.input-glass{
  background: rgba(255,255,255,.65);
  border: 1px solid rgba(255,255,255,.45);
  border-radius: 14px;
}
</style>
</head>
<body>

<div class="topbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="text-white">
      <div class="fw-semibold" style="font-size:1.05rem;">➕ Test yaratish</div>
      <div class="small" style="opacity:.9;">Yangi test qo‘shish</div>
    </div>
    <a href="/itele/admin/index.php" class="btn btn-light btn-sm btn-fancy">Admin</a>
  </div>
</div>

<div class="container my-4">
  <div class="glass p-4 p-md-5">
    <?php if($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold">Test nomi</label>
        <input class="form-control input-glass" name="title" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Davomiyligi (minut)</label>
        <input class="form-control input-glass" name="duration" type="number" value="120" min="1" required>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary btn-fancy" type="submit">Saqlash</button>
        <a class="btn btn-outline-secondary btn-fancy" href="/itele/admin/exams.php">Orqaga</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>