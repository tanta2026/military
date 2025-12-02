<?php
session_start();
$db = new PDO('sqlite:database.db');
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if(!$news) { header("Location: index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title><?=htmlspecialchars($news['title'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
  <style>body{font-family:'Cairo',sans-serif;}</style>
</head>
<body class="bg-light">
<?php include 'header.php'; ?>

<div class="container my-5">
  <div class="card shadow">
    <?php if($news['image']): ?>
      <img src="<?=htmlspecialchars($news['image'])?>" class="card-img-top">
    <?php endif; ?>
    <div class="card-body">
      <h1 class="card-title"><?=htmlspecialchars($news['title'])?></h1>
      <p class="text-muted"><i class="far fa-calendar"></i> <?=date('d/m/Y h:i A', strtotime($news['created_at']))?></p>
      <hr>
      <div class="mt-4" style="font-size:1.1rem; line-height:2;">
        <?=nl2br(htmlspecialchars($news['content']))?>
      </div>

      <?php if($news['file']): ?>
        <div class="mt-4">
          <a href="<?=htmlspecialchars($news['file'])?>" class="btn btn-success btn-lg" target="_blank">
            <i class="fas fa-download"></i> تحميل المرفق
          </a>
        </div>
      <?php endif; ?>

      <a href="index.php" class="btn btn-secondary mt-4">← العودة للرئيسية</a>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>