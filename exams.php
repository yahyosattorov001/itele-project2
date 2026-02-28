<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}
require __DIR__ . "/../config/db.php";

/* =========================
   DELETE (POST)
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $delete_id = (int)$_POST["delete_id"];

    // 1) options -> questions -> exam (FK bo‘lmasa ham ishlaydi)
    $stmt = $conn->prepare("
        DELETE o FROM exam_options o
        JOIN exam_questions q ON q.id = o.question_id
        WHERE q.exam_id = ?
    ");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM exam_questions WHERE exam_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM exam_sessions WHERE exam_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM exam_results WHERE exam_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM exams WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: /itele/admin/exams.php?deleted=1");
    exit;
}

$result = $conn->query("SELECT id, title, duration, created_at FROM exams ORDER BY id DESC");
$deleted = isset($_GET["deleted"]);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Testlar ro‘yxati</title>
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
</style>
</head>
<body>

<div class="topbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="text-white">
      <div class="fw-semibold" style="font-size:1.05rem;">📋 Testlar ro‘yxati</div>
      <div class="small" style="opacity:.9;">Testlarni boshqarish</div>
    </div>
    <div class="d-flex gap-2">
      <a href="/itele/admin/index.php" class="btn btn-light btn-sm btn-fancy">Admin panel</a>
      <a href="/itele/logout.php" class="btn btn-light btn-sm btn-fancy">Logout</a>
    </div>
  </div>
</div>

<div class="container my-4">

  <?php if($deleted): ?>
    <div class="alert alert-success glass p-3">✅ Test o‘chirildi.</div>
  <?php endif; ?>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <div class="fs-4 fw-semibold">Testlar</div>
      <div class="muted">Savol qo‘shish / tahrirlash / o‘chirish</div>
    </div>
    <a href="/itele/admin/create_exam.php" class="btn btn-primary btn-fancy">➕ Yangi test</a>
  </div>

  <div class="glass p-3">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nomi</th>
            <th>Davomiyligi</th>
            <th>Yaratilgan</th>
            <th style="width:260px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$row["id"] ?></td>
            <td class="fw-semibold"><?= htmlspecialchars($row["title"]) ?></td>
            <td><?= (int)$row["duration"] ?> min</td>
            <td class="muted"><?= htmlspecialchars($row["created_at"]) ?></td>
            <td class="d-flex gap-2 flex-wrap">
              <a class="btn btn-outline-primary btn-sm btn-fancy"
                 href="/itele/admin/add_question.php?exam_id=<?= (int)$row["id"] ?>">
                ➕ Savol
              </a>

              <a class="btn btn-outline-secondary btn-sm btn-fancy"
                 href="/itele/admin/edit_exam.php?exam_id=<?= (int)$row["id"] ?>">
                ✏️ Edit
              </a>

              <button class="btn btn-outline-danger btn-sm btn-fancy"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteModal"
                      data-id="<?= (int)$row["id"] ?>"
                      data-title="<?= htmlspecialchars($row["title"]) ?>">
                🗑 Delete
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Testni o‘chirish</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="delete_id" id="delete_id">
          <p class="mb-1"><b id="delete_title"></b></p>
          <p class="text-danger mb-0">Bu test va unga tegishli savollar/natijalar ham o‘chadi. Davom etamizmi?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Bekor</button>
          <button type="submit" class="btn btn-danger">Ha, o‘chirish</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const deleteModal = document.getElementById('deleteModal');
deleteModal.addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  const id = btn.getAttribute('data-id');
  const title = btn.getAttribute('data-title');

  document.getElementById('delete_id').value = id;
  document.getElementById('delete_title').textContent = "🧾 " + title;
});
</script>

</body>
</html>