<?php require_once __DIR__.'/functions.php'; $cur=basename($_SERVER['SCRIPT_NAME']); $title=($title??'Home').' | '.SITE['name'];
$LOGO=imgurl(IMG.'2026/03/dreamhouseph-logo-white-web-200h-300x100.png');
$nav=[['index.php','Home','house-door'],['about.php','About','info-circle'],['project.php','Projects','buildings'],['videos.php','Videos','camera-video'],['models.php','Dream House Models','houses'],['contact.php','Contact','telephone']]; ?>
<!doctype html><html lang="en"<?=!empty($navBelow)?' class="snapx"':''?>><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?=e($title)?></title>
<link rel="icon" href="assets/img/favicon.ico" sizes="any"><link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png"><link rel="icon" type="image/png" sizes="192x192" href="assets/img/icon-192.png"><link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png"><meta name="theme-color" content="#ffffff"><meta name="description" content="<?=e($desc??SITE['tag'])?>">
<?php $base=(!empty($_SERVER['HTTPS'])||($_SERVER['HTTP_X_FORWARDED_PROTO']??'')==='https'?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost'); $dir=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])),'/'); $og=$base.$dir.'/assets/img/og-image.jpg?v=1'; ?>
<link rel="canonical" href="<?=e($base.($_SERVER['REQUEST_URI']??'/'))?>"><meta property="og:type" content="website"><meta property="og:site_name" content="<?=e(SITE['name'])?>"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc??SITE['tag'])?>"><meta property="og:url" content="<?=e($base.($_SERVER['REQUEST_URI']??'/'))?>">
<meta property="og:image" content="<?=e($og)?>"><meta property="og:image:type" content="image/jpeg"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Antel Grand Village, Dream House PH">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="<?=e($og)?>">
<script>(function(h){h.classList.add('js');setTimeout(function(){if(!window.__dhOK)h.classList.remove('js')},3000);try{if(sessionStorage.getItem('dhph-pre'))h.classList.add('nopre')}catch(e){}if(!('CSSViewTransitionRule' in window))h.classList.add('pt')})(document.documentElement)</script>
<link rel="preload" href="assets/vendor/fonts/source-sans-3-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
<link rel="stylesheet" href="assets/vendor/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/vendor/fonts.css">
<link rel="stylesheet" href="assets/css/style.css?v=<?=filemtime(__DIR__.'/../assets/css/style.css')?>"><link rel="stylesheet" href="assets/css/mobile.css?v=8"><link rel="stylesheet" href="assets/css/chat.css?v=9"><link rel="stylesheet" href="assets/css/forms.css?v=1"></head><body class="<?=!empty($navBelow)?'home':''?>">
<div class="pre" aria-hidden="true"><img src="<?=e($LOGO)?>" alt=""><i></i></div>
<?php if(!empty($navBelow)): ?><div class="logobar"><a href="index.php"><img src="<?=e($LOGO)?>" alt="Dream House PH - <?=e(SITE['tag'])?>" width="210" height="70"></a></div><?php endif; ?>
<?php ob_start(); ?><nav class="navbar navbar-expand-lg top sticky-top" data-bs-theme="dark"><div class="container">
<a class="navbar-brand mini" href="index.php"><img src="<?=e($LOGO)?>" alt="Dream House PH" height="36"></a>
<button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-controls="nv" aria-expanded="false" aria-label="Toggle menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse justify-content-center" id="nv"><ul class="navbar-nav">
<?php foreach($nav as [$f,$l,$ic]): $on=$cur===$f||($f==='project.php'&&$cur==='project.php')||($f==='models.php'&&$cur==='model.php'); ?>
<?php if($f==='project.php'): ?><li class="nav-item"><button type="button" class="nav-link<?=$on?' active':''?>" data-bs-toggle="modal" data-bs-target="#projectsModal"><i class="bi bi-<?=$ic?>"></i> <?=$l?> <i class="bi bi-chevron-down small"></i></button></li>
<?php else: ?><li class="nav-item"><a class="nav-link<?=$on?' active':''?>" href="<?=$f?>"><i class="bi bi-<?=$ic?>"></i> <?=$l?></a></li><?php endif; endforeach; ?></ul></div></div></nav>
<?php $NAV=ob_get_clean(); if(empty($navBelow)) echo $NAV; ?><main id="main">
