<?php $title='Species'; include 'includes/header.php';
$q=trim($_GET['q']??''); $reg=(int)($_GET['region']??0); $en=$_GET['endemic']??''; $stt=(int)($_GET['status']??0); $fm=(int)($_GET['family']??0);
$page=max(1,(int)($_GET['page']??1)); $per=12;
$w=[];$p=[];
if($q!==''){ $w[]="(s.common_name LIKE :q1 OR s.scientific_name LIKE :q2 OR EXISTS(SELECT 1 FROM local_name ln WHERE ln.species_id=s.id AND ln.name LIKE :q3))"; $p[':q1']=$p[':q2']=$p[':q3']="%$q%"; }
if($reg){ $w[]="EXISTS(SELECT 1 FROM species_region sr WHERE sr.species_id=s.id AND sr.region_id=:r)"; $p[':r']=$reg; }
if($en==='1'||$en==='0'){ $w[]="s.is_endemic=:e"; $p[':e']=(int)$en; }
if($stt){ $w[]="s.status_id=:st"; $p[':st']=$stt; }
if($fm){ $w[]="s.family_id=:fm"; $p[':fm']=$fm; }
$wh=$w?'WHERE '.implode(' AND ',$w):'';
$c=$pdo->prepare("SELECT COUNT(*) FROM species s $wh"); $c->execute($p); $n=(int)$c->fetchColumn();
$pages=max(1,(int)ceil($n/$per)); $page=min($page,$pages); $off=($page-1)*$per;
$st=$pdo->prepare("SELECT s.*,f.family_name,c.status_name FROM species s JOIN family f ON f.id=s.family_id JOIN conservation_status c ON c.id=s.status_id $wh ORDER BY s.common_name LIMIT $per OFFSET $off"); $st->execute($p); $rows=$st->fetchAll();
$regions=$pdo->query('SELECT * FROM region ORDER BY id')->fetchAll(); $stats=$pdo->query('SELECT * FROM conservation_status ORDER BY id')->fetchAll(); $fams=$pdo->query('SELECT * FROM family ORDER BY family_name')->fetchAll();
$qs=$_GET; unset($qs['page']); ?>
<div class="container py-4"><h1></h1>
<form class="row g-2 mb-4 p-3 bg-white rounded shadow-sm" method="get">
<div class="col-lg-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search common, scientific or local name"></div>
<div class="col-6 col-lg-2"><select class="form-select" name="region"><option value="">All regions</option><?php foreach($regions as $r): ?><option value="<?= $r['id'] ?>" <?= $reg==$r['id']?'selected':'' ?>><?= e($r['region_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-6 col-lg-2"><select class="form-select" name="endemic"><option value="">Endemic: any</option><option value="1" <?= $en==='1'?'selected':'' ?>>Endemic: Yes</option><option value="0" <?= $en==='0'?'selected':'' ?>>Endemic: No</option></select></div>
<div class="col-6 col-lg-2"><select class="form-select" name="status"><option value="">All statuses</option><?php foreach($stats as $r): ?><option value="<?= $r['id'] ?>" <?= $stt==$r['id']?'selected':'' ?>><?= e($r['status_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-6 col-lg-2"><select class="form-select" name="family"><option value="">All families</option><?php foreach($fams as $r): ?><option value="<?= $r['id'] ?>" <?= $fm==$r['id']?'selected':'' ?>><?= e($r['family_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><button class="btn btn-g">Search</button> <a class="btn btn-outline-secondary" href="species.php">Reset</a> <span class="ms-2 text-muted"><?= $n ?> result(s)</span></div></form>
<div class="row g-4"><?php foreach($rows as $s) include 'includes/card.php'; if(!$rows) echo '<p class="text-muted">No butterflies match your search.</p>'; ?></div>
<?php if($pages>1): ?><nav class="mt-4"><ul class="pagination justify-content-center"><?php for($i=1;$i<=$pages;$i++): ?>
<li class="page-item <?= $i==$page?'active':'' ?>"><a class="page-link" href="?<?= e(http_build_query($qs+['page'=>$i])) ?>"><?= $i ?></a></li><?php endfor; ?></ul></nav><?php endif; ?></div>
<?php include 'includes/footer.php'; ?>
