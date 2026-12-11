<?php $title='Details'; include 'includes/header.php';
$id=(int)($_GET['id']??0);
$st=$pdo->prepare('SELECT s.*,f.family_name,c.status_name FROM species s JOIN family f ON f.id=s.family_id JOIN conservation_status c ON c.id=s.status_id WHERE s.id=:i'); $st->execute([':i'=>$id]); $s=$st->fetch();
if(!$s){ http_response_code(404); echo '<div class="container py-5"><h2>Butterfly not found.</h2><a href="species.php">Back to species</a></div>'; include 'includes/footer.php'; exit; }
$ln=$pdo->prepare('SELECT name,language FROM local_name WHERE species_id=:i ORDER BY language,name'); $ln->execute([':i'=>$id]); $names=$ln->fetchAll();
$rg=$pdo->prepare('SELECT r.region_name FROM species_region sr JOIN region r ON r.id=sr.region_id WHERE sr.species_id=:i ORDER BY r.id'); $rg->execute([':i'=>$id]); $regs=$rg->fetchAll(PDO::FETCH_COLUMN); ?>
<div class="container py-4"><a href="species.php">&larr; Back to species</a>
<div class="row g-4 mt-1"><div class="col-lg-6"><img class="img-fluid rounded shadow" src="<?= e(img_src($s['image_url'])) ?>" alt="<?= e($s['common_name']) ?>">
<p class="small text-muted mt-2">Photo credit: <?= e($s['image_credit']?:'Not documented') ?> · License: <?= e($s['image_license']?:'Not documented') ?>
<?php if($s['image_source_url']): ?> · <a href="<?= e($s['image_source_url']) ?>" target="_blank" rel="noopener">Image source</a><?php endif; ?></p></div>
<div class="col-lg-6"><h1><?= e($s['common_name']) ?></h1><h4 class="sci"><?= e($s['scientific_name']) ?></h4>
<table class="table bg-white"><tr><th>Family</th><td><?= e($s['family_name']) ?></td></tr>
<tr><th>Philippine endemic</th><td><?= $s['is_endemic']?'Yes':'No' ?></td></tr>
<tr><th>Conservation status</th><td><?= e($s['status_name']) ?></td></tr>
<tr><th>Distribution</th><td><?= $regs?e(implode(', ',$regs)):'Not documented' ?></td></tr>
<tr><th>Local names</th><td><?php if($names) foreach($names as $n) echo e($n['name']).' <small class="text-muted">('.e($n['language']).')</small><br>'; else echo 'Not documented'; ?></td></tr>
<tr><th>Source</th><td><?= e($s['source']?:'Not documented') ?><?php if($s['source_url']): ?><br><a href="<?= e($s['source_url']) ?>" target="_blank" rel="noopener">Reference link</a><?php endif; ?></td></tr></table></div></div>
<h4 class="mt-3">Description</h4><p><?= nl2br(e($s['description'])) ?></p></div>
<?php include 'includes/footer.php'; ?>
