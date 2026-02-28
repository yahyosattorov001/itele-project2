<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}
require __DIR__ . "/../config/db.php";

$q = trim($_GET["q"] ?? "");

// Search bo‘lsa
$sql = "
SELECT 
  r.id,
  r.user_id,
  r.exam_id,
  r.total_questions,
  r.correct_answers,
  r.percent,
  r.created_at,
  u.full_name,
  u.email,
  e.title
FROM exam_results r
JOIN users u ON u.id = r.user_id
JOIN exams e ON e.id = r.exam_id
";

if ($q !== "") {
    $sql .= " WHERE u.full_name LIKE ? OR u.email LIKE ? OR e.title LIKE ? ";
    $sql .= " ORDER BY r.id DESC";
    $stmt = $conn->prepare($sql);
    $like = "%" . $q . "%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY r.id DESC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Natijalar</title>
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
  border: 1px solid rgba(255,255,255,.45);
  border-radius: 14px;
}
</style>
</head>

<body>

<div class="topbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="text-white">
      <div class="fw-semibold" style="font-size:1.05rem;">📊 Natijalar</div>
      <div class="small" style="opacity:.9;">Student test natijalari</div>
    </div>
    <div class="d-flex gap-2">
      <a href="/itele/admin/index.php" class="btn btn-light btn-sm btn-fancy">Admin panel</a>
      <a href="/itele/logout.php" class="btn btn-light btn-sm btn-fancy">Logout</a>
    </div>
  </div>
</div>

<div class="container my-4">

  <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
      <div class="fs-4 fw-semibold">Natijalar ro‘yxati</div>
      <div class="muted">Qidiruv: student / email / test nomi</div>
    </div>

    <form class="d-flex gap-2" method="GET">
      <input class="form-control input-glass" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="🔎 Qidirish...">
      <button class="btn btn-primary btn-fancy" type="submit">Qidir</button>
      <a class="btn btn-outline-secondary btn-fancy" href="/itele/admin/results.php">Tozalash</a>
    </form>
  </div>

  <div class="glass p-3">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Email</th>
            <th>Test</th>
            <th>To‘g‘ri / Jami</th>
            <th>%</th>
            <th>Sana</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <?php
              // Percentni har doim qayta hisoblaymiz (DBda eski 0 bo‘lib qolgan bo‘lsa ham)
              $t = (int)$row["total_questions"];
              $c = (int)$row["correct_answers"];
              $p = ($t > 0) ? (int)round(($c / $t) * 100) : 0;

              $badge = "danger";
              if ($p >= 60) $badge = "success";
              else if ($p >= 40) $badge = "warning";
            ?>
            <tr>
              <td><?= (int)$row["id"] ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($row["full_name"]) ?></td>
              <td class="muted"><?= htmlspecialchars($row["email"]) ?></td>
              <td><?= htmlspecialchars($row["title"]) ?></td>
              <td><?= $c ?> / <?= $t ?></td>
              <td>
                <span class="badge bg-<?= $badge ?>"><?= $p ?>%</span>
              </td>
              <td class="muted"><?= htmlspecialchars($row["created_at"]) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center muted py-4">
              Natijalar topilmadi.
            </td>
          </tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

</body>
</html>
<?php
if (isset($stmt) && $stmt) $stmt->close();
?>