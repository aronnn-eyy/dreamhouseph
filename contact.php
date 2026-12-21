<?php require_once 'includes/functions.php'; sess(); $title='Contact';
$LOOK=['House and Lot','Lot only','Condo','Commercial Lots','Other']; $SRC=['Facebook','Web Search','Referred by a friend or family','Other'];
$err=[]; $v=['name'=>'','email'=>'','mobile'=>'','looking'=>$LOOK[0],'source'=>$SRC[0],'message'=>''];
$ok=!empty($_GET['sent'])&&!empty($_SESSION['sent']); if($ok) unset($_SESSION['sent']);   /* shown once, so a refresh never shows it twice */
if(!empty($_GET['model']) && isset($MODELS[$_GET['model']])) $v['message']='I am interested in the '.$MODELS[$_GET['model']][0].' model.';
elseif(!empty($_GET['project']) && isset($PROJECTS[$_GET['project']])) $v['message']='I am interested in '.$PROJECTS[$_GET['project']]['name'].'.';
if($_SERVER['REQUEST_METHOD']==='POST'){
 foreach($v as $k=>$_) $v[$k]=is_string($_POST[$k]??null)?trim($_POST[$k]):'';
 if(!hash_equals(csrf(),(string)($_POST['t']??''))) $err[]='Session expired. Please try again.';
 if(!empty($_POST['website'])) $err[]='Could not send.';
 if(mb_strlen($v['name'])<2||mb_strlen($v['name'])>100) $err[]='Enter your full name.';
 if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL)||strlen($v['email'])>150) $err[]='Enter a valid email address.';
 if(!preg_match('/^[+0-9 ()-]{7,20}$/',$v['mobile'])) $err[]='Enter a valid mobile number.';
 if(!in_array($v['looking'],$LOOK,true)) $v['looking']=$LOOK[0];
 if(!in_array($v['source'],$SRC,true)) $v['source']=$SRC[0];
 if(mb_strlen($v['message'])<5) $err[]='Write a short message.';
 if(mb_strlen($v['message'])>2000) $err[]='Your message is too long (2000 characters max).';
 if(!$err){ $row=$v+['at'=>date('c')];
  if(file_put_contents(__DIR__.'/storage/inquiries.jsonl',json_encode($row,JSON_UNESCAPED_UNICODE).PHP_EOL,FILE_APPEND|LOCK_EX)!==false){
   unset($_SESSION['t']); $_SESSION['sent']=1; header('Location: contact.php?sent=1',true,303); exit; }   /* post/redirect/get: refreshing no longer re-sends the form */
  $err[]='Could not save your inquiry. Please call us instead.'; }
}
require 'includes/header.php';
$ig=fn($ic,$f)=>'<div class="input-group"><span class="input-group-text"><i class="bi bi-'.$ic.'"></i></span>'.$f.'</div>'; ?>
<section class="container py-5"><div class="row g-5"><div class="col-lg-5"><h1>Contact us</h1><p class="lead">Let us help you take the next step toward your dream home.</p>
<p><a href="tel:<?=SITE['tel']?>" class="btn btn-outline-dark mb-2"><i class="bi bi-telephone"></i> <?=e(SITE['phone'])?></a><br><a href="mailto:<?=e(SITE['email'])?>" class="btn btn-outline-dark mb-2"><i class="bi bi-envelope"></i> <?=e(SITE['email'])?></a><br><a href="<?=e(SITE['fb'])?>" target="_blank" rel="noopener" class="btn btn-outline-dark"><i class="bi bi-facebook"></i> Facebook</a></p></div>
<div class="col-lg-7"><?php if($ok): ?><div class="alert alert-success" role="status"><i class="bi bi-check-circle"></i> Thank you. Your inquiry was received and we will contact you soon.</div><?php else: foreach($err as $x) echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle"></i> '.e($x).'</div>'; ?>
<form method="post" class="row g-3"><input type="hidden" name="t" value="<?=csrf()?>"><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
<div class="col-12"><label class="form-label" for="f-name">Full name</label><?=$ig('person','<input class="form-control" id="f-name" name="name" required maxlength="100" autocomplete="name" value="'.e($v['name']).'">')?></div>
<div class="col-md-6"><label class="form-label" for="f-email">Email</label><?=$ig('envelope','<input class="form-control" id="f-email" type="email" name="email" required maxlength="150" autocomplete="email" value="'.e($v['email']).'">')?></div>
<div class="col-md-6"><label class="form-label" for="f-mobile">Mobile number</label><?=$ig('phone','<input class="form-control" id="f-mobile" type="tel" inputmode="tel" name="mobile" required maxlength="20" autocomplete="tel" value="'.e($v['mobile']).'">')?></div>
<div class="col-md-6"><label class="form-label" for="f-look">Looking for</label><select class="form-select" id="f-look" name="looking"><?php foreach($LOOK as $o) echo '<option'.($v['looking']===$o?' selected':'').'>'.$o.'</option>';?></select></div>
<div class="col-md-6"><label class="form-label" for="f-src">How did you learn about us?</label><select class="form-select" id="f-src" name="source"><?php foreach($SRC as $o) echo '<option'.($v['source']===$o?' selected':'').'>'.$o.'</option>';?></select></div>
<div class="col-12"><label class="form-label" for="f-msg">Message</label><textarea class="form-control" id="f-msg" name="message" rows="5" required maxlength="2000"><?=e($v['message'])?></textarea></div>
<div class="col-12"><button class="btn btn-warning btn-lg"><i class="bi bi-send"></i> Send inquiry</button></div></form><?php endif; ?></div></div></section>
<?php require 'includes/footer.php'; ?>
