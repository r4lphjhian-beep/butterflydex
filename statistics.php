<?php $title='Statistics'; include 'includes/header.php';
$total=max(1,(int)$pdo->query('SELECT COUNT(*) FROM species')->fetchColumn());
$sets=[
 'By conservation status'=>$pdo->query('SELECT c.status_name n,COUNT(s.id) k FROM conservation_status c LEFT JOIN species s ON s.status_id=c.id GROUP BY c.id ORDER BY c.id')->fetchAll(),
 'By family'=>$pdo->query('SELECT f.family_name n,COUNT(s.id) k FROM family f LEFT JOIN species s ON s.family_id=f.id GROUP BY f.id ORDER BY k DESC')->fetchAll(),
 'By region (species recorded)'=>$pdo->query('SELECT r.region_name n,COUNT(sr.species_id) k FROM region r LEFT JOIN species_region sr ON sr.region_id=r.id GROUP BY r.id ORDER BY r.id')->fetchAll(),
 'Endemic status'=>$pdo->query("SELECT IF(is_endemic=1,'Philippine endemic','Not endemic') n,COUNT(*) k FROM species GROUP BY is_endemic")->fetchAll()]; ?>
<div class="container py-4"><h1>Statistics</h1><p class="text-muted"><?= $total ?> species in the database.</p><div class="row g-4">
<?php foreach($sets as $t=>$rows): ?><div class="col-lg-6"><div class="bg-white p-3 rounded shadow-sm"><h5><?= e($t) ?></h5>
<?php foreach($rows as $r): ?><div class="mb-2"><div class="d-flex justify-content-between small"><span><?= e($r['n']) ?></span><span><?= (int)$r['k'] ?></span></div>
<div class="progress"><div class="progress-bar bg-success" style="width:<?= round($r['k']/$total*100) ?>%"></div></div></div><?php endforeach; ?></div></div><?php endforeach; ?></div></div>
<?php include 'includes/footer.php'; ?>
