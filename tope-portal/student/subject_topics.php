<?php
// student/subject_topics.php
require_once __DIR__ . '/../config.php';
$user = current_user();
$student = $pdo->prepare('SELECT * FROM users WHERE id=:id LIMIT 1');
$student->execute(['id'=>$user['id']]); $student = $student->fetch();

$subject_id = (int)($_GET['id'] ?? 0);
$term = trim($_GET['term'] ?? '');
$q = trim($_GET['q'] ?? '');

$subject = $pdo->prepare('SELECT * FROM subjects WHERE id=:id LIMIT 1');
$subject->execute(['id'=>$subject_id]);
$sub = $subject->fetch();
if (!$sub) { header('Location: dashboard.php'); exit; }

$sql = 'SELECT t.*, u.name as teacher_name FROM topics t JOIN users u ON u.id = t.teacher_id WHERE t.subject_id = :sid AND t.class = :class';
$params = ['sid'=>$subject_id,'class'=>$student['class']];
if ($term !== '') { $sql .= ' AND t.term = :term'; $params['term']=$term; }
if ($q !== '') { $sql .= ' AND (t.title LIKE :q OR t.body LIKE :q)'; $params['q']="%$q%"; }
$sql .= ' ORDER BY t.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$topics = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Topics - <?=htmlspecialchars($sub['name'])?></title><link href="/assets/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container">
  <h3><?=htmlspecialchars($sub['name'])?> — Topics for <?=htmlspecialchars($student['class'])?></h3>
  <a href="dashboard.php" class="btn btn-secondary btn-sm mb-3">Back</a>

  <form class="row g-2 mb-3">
    <div class="col-md-3"><input name="q" class="form-control" placeholder="Search" value="<?=htmlspecialchars($q)?>"></div>
    <div class="col-md-3">
      <select name="term" class="form-control">
        <option value="">All terms</option>
        <option <?=($term=='First')?'selected':''?>>First</option>
        <option <?=($term=='Second')?'selected':''?>>Second</option>
        <option <?=($term=='Third')?'selected':''?>>Third</option>
      </select>
    </div>
    <input type="hidden" name="id" value="<?=htmlspecialchars($subject_id)?>">
    <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
  </form>

  <?php if(empty($topics)): ?><p>No topics found.</p><?php else: ?>
    <ul class="list-group">
      <?php foreach($topics as $t): ?>
        <li class="list-group-item">
          <strong><?=htmlspecialchars($t['title'])?></strong><br>
          <small><?=htmlspecialchars($t['teacher_name'])?> | <?=htmlspecialchars($t['term'])?></small>
          <p><?=nl2br(htmlspecialchars(substr($t['body'],0,400)))?>...</p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

</div></body></html>
