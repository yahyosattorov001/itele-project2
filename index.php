<?php
session_start();
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "teacher") {
    header("Location: /itele/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{
  --card:#ffffffcc; --text:#0f172a; --muted:#475569; --ring:rgba(99,102,241,.25);
  --bg: radial-gradient(1200px 700px at 10% 10%, rgba(14,165,233,.25), transparent 60%),
        radial-gradient(1000px 600px at 90% 20%, rgba(99,102,241,.25), transparent 55%),
        linear-gradient(135deg, #f8fafc, #eef2ff);
  --top: linear-gradient(135deg, rgba(14,165,233,.92), rgba(99,102,241,.92));
}
body{ background: var(--bg); color:var(--text); min-height:100vh; }
.topbar{ background:var(--top); border-bottom:1px solid rgba(255,255,255,.25); backdrop-filter: blur(10px); }
.glass{ background:var(--card); border:1px solid rgba(255,255,255,.35); backdrop-filter: blur(10px);
        box-shadow:0 10px 30px rgba(2,6,23,.10); border-radius:18px; }
.muted{ color:var(--muted); }
.card-link{ text-decoration:none; color:inherit; }
.tile{ transition:transform .18s ease, box-shadow .18s ease; }
.tile:hover{ transform:translateY(-4px); box-shadow:0 16px 40px rgba(2,6,23,.14); }
.btn-fancy{ border-radius:14px; box-shadow:0 10px 22px rgba(2,6,23,.12); }
.btn-fancy:focus{ box-shadow: 0 0 0 .25rem var(--ring); }
</style>
</head>
<body>

<div class="topbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="text-white">
      <div class="fw-semibold" style="font-size:1.05rem;">🛠 ITele • Admin Panel</div>
      <div class="small" style="opacity:.9;">Testlar va savollarni boshqarish</div>
    </div>
    <a href="/itele/logout.php" class="btn btn-light btn-sm btn-fancy">Logout</a>
  </div>
</div>

<div class="container my-4">
  <div class="row g-3">

    <div class="col-md-4">
      <a class="card-link" href="/itele/admin/create_exam.php">
        <div class="glass p-4 tile h-100">
          <div class="fs-5 fw-semibold">➕ Test yaratish</div>
          <div class="muted mt-2">Yangi test ochish va davomiylik berish</div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a class="card-link" href="/itele/admin/exams.php">
        <div class="glass p-4 tile h-100">
          <div class="fs-5 fw-semibold">📋 Testlar ro‘yxati</div>
          <div class="muted mt-2">Testlarni ko‘rish, savol qo‘shish</div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a class="card-link" href="/itele/admin/results.php">
        <div class="glass p-4 tile h-100">
          <div class="fs-5 fw-semibold">📊 Natijalar</div>
          <div class="muted mt-2">Student natijalarini ko‘rish</div>
        </div>
      </a>
    </div>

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