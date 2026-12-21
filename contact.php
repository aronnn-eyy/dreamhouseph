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
$msgs=array_map(fn($x)=>['error',$x],$err); if($ok) $msgs[]=['success','Your inquiry was received. We will contact you soon.'];
$SUG=['Price list'=>'Please send me the latest price list.','Site visit'=>'I would like to schedule a site visit.','Payment terms'=>'What payment terms and financing options are available?','Available units'=>'Which units are still available?'];
echo toasts($msgs); ?>
<section class="container py-5"><div class="row g-4 g-lg-5">
<div class="col-lg-5"><h1>Contact us</h1><p class="lead">Let us help you take the next step toward your dream home.</p>
<ul class="reach">
<li><a href="tel:<?=SITE['tel']?>"><i class="bi bi-telephone"></i><span>Call us<b><?=e(SITE['phone'])?></b></span></a><button type="button" data-copy="<?=e(SITE['phone'])?>" aria-label="Copy phone number"><i class="bi bi-copy"></i></button></li>
<li><a href="mailto:<?=e(SITE['email'])?>"><i class="bi bi-envelope"></i><span>Email<b><?=e(SITE['email'])?></b></span></a><button type="button" data-copy="<?=e(SITE['email'])?>" aria-label="Copy email address"><i class="bi bi-copy"></i></button></li>
<li><a href="<?=e(SITE['fb'])?>" target="_blank" rel="noopener"><i class="bi bi-facebook"></i><span>Message us on<b>Facebook</b></span></a></li></ul></div>
<div class="col-lg-7"><form method="post" id="inq" class="sheet row g-3"><input type="hidden" name="t" value="<?=csrf()?>"><input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
<fieldset class="col-12"><legend class="form-label">Looking for</legend><div class="pick"><?php foreach($LOOK as $i=>$o) echo '<input type="radio" name="looking" id="lk'.$i.'" value="'.e($o).'"'.($v['looking']===$o?' checked':'').'><label for="lk'.$i.'">'.e($o).'</label>'; ?></div></fieldset>
<div class="col-12"><label class="form-label" for="f-name">Full name</label><input class="form-control" id="f-name" name="name" required minlength="2" maxlength="100" autocomplete="name" data-err="Enter your full name." value="<?=e($v['name'])?>"></div>
<div class="col-md-6"><label class="form-label" for="f-email">Email</label><input class="form-control" id="f-email" type="email" name="email" required maxlength="150" autocomplete="email" data-err="Enter a valid email address." value="<?=e($v['email'])?>"><button type="button" id="fix" hidden></button></div>
<div class="col-md-6"><label class="form-label" for="f-mobile">Mobile number</label><input class="form-control" id="f-mobile" type="tel" name="mobile" required pattern="[+0-9 \(\)\-]{7,20}" maxlength="20" autocomplete="tel" placeholder="09XX XXX XXXX" data-err="Enter a valid mobile number." value="<?=e($v['mobile'])?>"></div>
<div class="col-12"><label class="form-label" for="f-msg">Message</label><div class="sugs"><?php foreach($SUG as $l=>$t) echo '<button type="button" data-sug="'.e($t).'"><i class="bi bi-plus"></i>'.e($l).'</button>'; ?></div>
<textarea class="form-control" id="f-msg" name="message" rows="5" required minlength="5" maxlength="2000" data-err="Write a short message."><?=e($v['message'])?></textarea><div class="count"><span id="cnt">0</span> / 2000</div></div>
<div class="col-md-6"><label class="form-label" for="f-src">How did you learn about us?</label><select class="form-select" id="f-src" name="source"><?php foreach($SRC as $o) echo '<option'.($v['source']===$o?' selected':'').'>'.e($o).'</option>';?></select></div>
<div class="col-md-6 d-flex align-items-end"><button class="btn btn-warning btn-lg w-100" id="send"><i class="bi bi-send"></i> <span>Send inquiry</span></button></div></form></div></div></section>
<?php require 'includes/footer.php'; ?>
