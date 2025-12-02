<?php session_start(); ?>
<?php
$db = new PDO('sqlite:database.db');
$db->exec("CREATE TABLE IF NOT EXISTS news (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT,
    image TEXT,
    file TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");
$news = $db->query("SELECT * FROM news ORDER BY id DESC LIMIT 12")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مدرسة طنطا الثانوية العسكرية بنين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f5f5f5; }
        .navbar { background: #1a3d1a !important; }
        .header { background: linear-gradient(rgba(0,0,0,0.75),rgba(0,0,0,0.75)), url('https://i.imgur.com/1Q1Yc9M.jpg'); background-size: cover; color: white; }
        .btn-military { background:#2e4e1e; border:none; }
        .btn-military:hover { background:#1a3d1a; }
        footer { background:#1a3d1a; }
        .card { transition:0.3s; }
        .card:hover { transform:translateY(-10px); box-shadow:0 10px 20px rgba(0,0,0,0.2); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="/">طنطا الثانوية العسكرية بنين</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">عن المدرسة</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">تواصل معنا</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="admin/">لوحة التحكم</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="header text-center py-5">
  <div class="container py-5">
    <h1 class="display-4 fw-bold">مدرسة طنطا الثانوية العسكرية بنين</h1>
    <p class="lead mb-4">تربية عسكرية – انضباط – تفوق</p>
    <img src="logo.png" alt="شعار المدرسة" class="img-fluid" style="max-height:160px;">
  </div>
</header>

<div class="container my-5">
  <h2 class="text-center mb-5 fw-bold text-dark">آخر الأخبار والأنشطة</h2>
  <div class="row g-4">
    <?php foreach($news as $n): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm">
        <?php if($n['image']): ?>
          <img src="<?=htmlspecialchars($n['image'])?>" class="card-img-top" style="height:220px; object-fit:cover;">
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?=htmlspecialchars($n['title'])?></h5>
          <p class="card-text flex-grow-1"><?=nl2br(htmlspecialchars(substr($n['content'],0,130)))?>...</p>
          <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted"><?=date('d/m/Y', strtotime($n['created_at']))?></small>
            <a href="news.php?id=<?=$n['id']?>" class="btn btn-military text-white btn-sm">اقرأ المزيد</a>
          </div>
          <?php if($n['file']): ?>
            <a href="<?=htmlspecialchars($n['file'])?>" class="btn btn-success btn-sm mt-2" target="_blank">
              <i class="fas fa-download"></i> تحميل المرفق
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if(empty($news)): ?>
    <div class="text-center py-5">
      <h4>لا توجد أخبار حالياً</h4>
      <p>سيتم نشر الأخبار قريباً إن شاء الله</p>
    </div>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>