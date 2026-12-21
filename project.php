<?php require_once 'includes/functions.php'; $k=$_GET['p']??'';
if(!isset($PROJECTS[$k])){ $title='Projects'; require 'includes/header.php'; echo '<section class="container py-5"><h1>Projects</h1><div class="row g-4">';
 foreach($PROJECTS as $kk=>$p) echo tile('project.php?p='.$kk,$p['hero'],$p['name'],$p['loc'],0,'col-md-6'); echo '</div></section>'; require 'includes/footer.php'; exit; }
$p=$PROJECTS[$k]; $title=$p['name']; $desc=$p['intro']; require 'includes/header.php'; ?>
<section class="hero sm"><?=img($p['hero'],$p['name'],2)?><div class="container"><h1><?=e($p['name'])?></h1><p><?=e($p['intro'])?></p><a class="btn btn-warning btn-lg" href="contact.php?project=<?=e($k)?>"><i class="bi bi-envelope"></i> Inquire about this project</a></div></section>
<section class="container py-5"><div class="row row-cols-1 row-cols-md-3 g-3 mb-4 text-center"><?php foreach([['Developer',$p['dev'],'building'],['Location',$p['loc'],'geo-alt'],['Scale',$p['size'],'arrows-fullscreen']] as $f): ?><div class="col"><div class="card h-100"><div class="card-body"><i class="bi bi-<?=$f[2]?> fs-3 text-warning"></i><div class="small text-secondary"><?=$f[0]?></div><strong><?=e($f[1])?></strong></div></div></div><?php endforeach;?></div>
<div class="col-lg-9"><?php foreach($p['body'] as $b) echo '<p>'.e($b).'</p>'; ?></div>
<?php if($p['villages']):?><h2><i class="bi bi-houses"></i> Villages</h2><ul class="chips list-unstyled"><?php foreach($p['villages'] as $v) echo '<li>'.e($v).'</li>';?></ul><?php endif;?>
<h2><i class="bi bi-stars"></i> Amenities</h2><ul class="chips list-unstyled"><?php foreach($p['amenities'] as $v) echo '<li><i class="bi bi-check2-circle"></i> '.e($v).'</li>';?></ul>
<?php if(!empty($p['nearby'])):?><h2><i class="bi bi-signpost-2"></i> Nearby</h2><ul class="list-group list-group-flush"><?php foreach($p['nearby'] as $v) echo '<li class="list-group-item">'.e($v).'</li>';?></ul><?php endif;?>
<h2><i class="bi bi-images"></i> Gallery</h2><div class="row g-2 gallery"><?php foreach($p['gallery'] as $g) echo '<div class="col-6 col-md-4 col-lg-3"><a href="'.e(imgurl($g)).'" class="lb d-block">'.img($g,$p['name']).'</a></div>';?></div>
<h2><i class="bi bi-house-heart"></i> Available models</h2><div class="row g-4"><?php foreach($MODELS as $mk=>$m) if($m[1]===$k) echo tile('model.php?m='.$mk,$m[5],$m[0],specs($m));?></div>
<h2><i class="bi bi-chat-quote"></i> What residents say</h2><div class="row g-3"><?php foreach($p['reviews'] as $r):?><div class="col-md-4"><blockquote class="h-100"><p><?=e($r[1])?></p><footer><?=e($r[0])?></footer></blockquote></div><?php endforeach;?></div>
<h2><i class="bi bi-geo-alt"></i> Location</h2><div class="ratio ratio-21x9"><iframe src="<?=e($p['map'])?>" loading="lazy" title="Map of <?=e($p['name'])?>" class="rounded"></iframe></div></section>
<?php require 'includes/footer.php'; ?>
