<?php require_once 'includes/functions.php'; $k=$_GET['m']??''; if(!isset($MODELS[$k])){header('Location: models.php');exit;}
$m=$MODELS[$k]; $pr=$PROJECTS[$m[1]]; $title=$m[0].' model'; require 'includes/header.php'; ?>
<section class="container py-5"><div class="row g-5"><div class="col-lg-7"><?=img($m[5],$m[0],2)?></div><div class="col-lg-5"><p class="text-secondary"><i class="bi bi-geo-alt"></i> <a href="project.php?p=<?=e($m[1])?>"><?=e($pr['name'])?></a>, <?=e($pr['loc'])?></p><h1><?=e($m[0])?></h1>
<p class="lead"><i class="bi bi-door-open"></i> <?=e(specs($m))?></p>
<?php if($m[4]):?><ul class="chips list-unstyled"><?php foreach($m[4] as $f) echo '<li><i class="bi bi-check2"></i> '.e($f).'</li>';?></ul><?php endif;?>
<a class="btn btn-warning" href="contact.php?project=<?=e($m[1])?>&model=<?=e($k)?>"><i class="bi bi-chat-left-text"></i> Ask about <?=e($m[0])?></a>
<div class="card mt-4"><div class="card-body"><h3 class="h5"><i class="bi bi-calculator"></i> Estimate your monthly payment</h3><div class="row g-2">
<div class="col-12"><label class="form-label" for="price">Price (₱)</label><input class="form-control" id="price" type="number" min="0" placeholder="e.g. 4500000"></div>
<div class="col-4"><label class="form-label" for="down">Down (%)</label><input class="form-control" id="down" type="number" value="20" min="0" max="90"></div>
<div class="col-4"><label class="form-label" for="rate">Interest (%/yr)</label><input class="form-control" id="rate" type="number" value="7" step="0.1"></div>
<div class="col-4"><label class="form-label" for="yrs">Years</label><input class="form-control" id="yrs" type="number" value="20" min="1" max="30"></div></div>
<p class="mt-3 mb-1">Estimated monthly: <strong id="out" class="fs-4">₱0</strong></p><p class="text-secondary small mb-0">For illustration only. Ask us for actual prices and terms.</p></div></div></div></div></section>
<?php require 'includes/footer.php'; ?>
