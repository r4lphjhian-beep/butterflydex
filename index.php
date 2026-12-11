<?php $title='Home'; include 'includes/header.php';
$total=(int)$pdo->query('SELECT COUNT(*) FROM species')->fetchColumn();
$end=(int)$pdo->query('SELECT COUNT(*) FROM species WHERE is_endemic=1')->fetchColumn();
$fam=(int)$pdo->query('SELECT COUNT(*) FROM family')->fetchColumn();
$base='SELECT s.*,f.family_name,c.status_name FROM species s JOIN family f ON f.id=s.family_id JOIN conservation_status c ON c.id=s.status_id ';
$feat=$pdo->query($base.'WHERE s.is_endemic=1 ORDER BY RAND() LIMIT 4')->fetchAll();
$day=null; if($total){ $off=(int)date('z')%$total; $st=$pdo->prepare($base.'ORDER BY s.id LIMIT 1 OFFSET :o'); $st->bindValue(':o',$off,PDO::PARAM_INT); $st->execute(); $day=$st->fetch(); } ?>
<section class="hero text-center"><div class="container"><h1 class="display-3">PINOYDEX</h1>
<p class="lead">Discover the Beauty of Philippine Butterflies.</p>
<p class="mx-auto" style="max-width:640px">A searchable digital field guide and database of butterfly species found in the Philippine archipelago.</p>
<a href="species.php" class="btn btn-pd btn-lg">Explore Butterflies</a></div></section>
<div class="container my-5"><div class="row g-3 text-center">
<div class="col-md-4"><div class="stat"><b><?= $total ?></b><div>Documented species</div></div></div>
<div class="col-md-4"><div class="stat"><b><?= $end ?></b><div>Philippine endemic</div></div></div>
<div class="col-md-4"><div class="stat"><b><?= $fam ?></b><div>Butterfly families</div></div></div></div></div>
<div class="container"><h2 class="mb-3">Featured Endemic Butterflies</h2><div class="row g-4">
<?php foreach($feat as $s) include 'includes/card.php'; ?></div></div>
<?php if($day): ?><div class="container mt-5"><h2 class="mb-3">Butterfly of the Day</h2><div class="row g-4"><?php $s=$day; include 'includes/card.php'; ?></div></div><?php endif; ?>
<?php include 'includes/footer.php'; ?>
