<?php $title='House Models'; require 'includes/header.php';
$fp=$_GET['project']??''; $fb=$_GET['beds']??''; $list=array_filter($MODELS,fn($m)=>(!$fp||$m[1]===$fp)&&(!$fb||$m[2]==$fb)); ?>
<section class="container py-5"><h1>House models</h1>
<form class="row g-2 mb-4" method="get"><div class="col-md-4"><select class="form-select" name="project"><option value="">All projects</option><?php foreach($PROJECTS as $k=>$p):?><option value="<?=$k?>" <?=$fp===$k?'selected':''?>><?=e($p['name'])?></option><?php endforeach;?></select></div>
<div class="col-md-3"><select class="form-select" name="beds"><option value="">Any bedrooms</option><?php foreach([3,4] as $b):?><option <?=$fb==$b?'selected':''?>><?=$b?></option><?php endforeach;?></select></div>
<div class="col-auto"><button class="btn btn-warning"><i class="bi bi-funnel"></i> Filter</button> <a class="btn btn-outline-secondary" href="models.php"><i class="bi bi-x-circle"></i> Clear</a></div></form>
<?php if(!$list) echo '<div class="alert alert-light border">No models match these filters.</div>'; ?>
<div class="row g-4"><?php $n=0; foreach($list as $k=>$m) echo tile('model.php?m='.$k,$m[5],$m[0],$PROJECTS[$m[1]]['name'].' · '.specs($m),($n++%3)*.1);?></div></section>
<?php require 'includes/footer.php'; ?>
