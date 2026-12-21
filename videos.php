<?php $title='Videos'; require 'includes/header.php';
$ok=fn($u)=>preg_match('~^https://(www\.youtube(-nocookie)?\.com/embed/|www\.facebook\.com/plugins/video\.php)~',$u);
$vids=array_filter($VIDEOS,fn($v)=>$ok($v[1]??'')); ?>
<section class="container py-5"><div class="row justify-content-center"><div class="col-lg-8"><h1><i class="bi bi-camera-video text-warning"></i> Virtual presentation</h1><p class="lead">Can't visit yet? Ask us for a virtual walkthrough of any model or village.</p></div></div>
<?php if($vids): ?><div class="row g-4 mb-4"><?php foreach($vids as $i=>$v): ?><div class="col-md-6" data-a="up" style="--d:<?=($i%2)*.1?>s"><div class="ratio ratio-16x9"><iframe src="<?=e($v[1])?>" title="<?=e($v[0])?>" loading="lazy" allowfullscreen class="rounded"></iframe></div><p class="mt-2 fw-semibold"><?=e($v[0])?></p></div><?php endforeach; ?></div><?php endif; ?>
<div class="row justify-content-center"><div class="col-lg-8"><a class="btn btn-warning" href="contact.php"><i class="bi bi-play-circle"></i> Request a virtual tour</a></div></div></section>
<?php require 'includes/footer.php'; ?>
