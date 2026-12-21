<?php require_once 'includes/functions.php'; sess(); $title='Inquiries'; $noindex=true; $bad=false; $PW=(string)(getenv('DHPH_ADMIN_PASSWORD')?:SITE['admin_password']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $pw=$_POST['pw']??'';
 if(is_string($pw)&&hash_equals($PW,$pw)){ session_regenerate_id(true); $_SESSION['adm']=1; } else { $bad=true; usleep(600000); } }
if(isset($_GET['out'])){ unset($_SESSION['adm']); session_regenerate_id(true); header('Location: admin.php'); exit; }
require 'includes/header.php'; echo '<section class="container py-5">';
if(empty($_SESSION['adm'])){ echo '<h1>Admin</h1>'.($bad?'<div class="alert alert-danger col-md-5" role="alert">Wrong password.</div>':'').'<form method="post" class="col-md-5"><label class="form-label" for="pw">Password</label><input class="form-control mb-3" id="pw" type="password" name="pw" autocomplete="current-password" required><button class="btn btn-warning"><i class="bi bi-box-arrow-in-right"></i> Sign in</button></form>';
}else{ $f=__DIR__.'/storage/inquiries.jsonl'; $L=is_file($f)?file($f,FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES):[]; $rows=array_reverse(array_filter(array_map(fn($l)=>json_decode($l,true),$L)));
 if($PW==='change-me-now') echo '<div class="alert alert-warning" role="alert"><i class="bi bi-exclamation-triangle"></i> The admin password is still the default. Set <code>DHPH_ADMIN_PASSWORD</code> or change it in <code>includes/data.php</code>.</div>';
 echo '<h1>Inquiries ('.count($rows).')</h1><p><a class="btn btn-outline-dark btn-sm" href="admin.php?out=1"><i class="bi bi-box-arrow-right"></i> Sign out</a></p><div class="table-responsive"><table class="table table-striped align-middle bg-white"><tr><th>Date</th><th>Name</th><th>Contact</th><th>Looking for</th><th>Source</th><th>Message</th></tr>';
 foreach($rows as $r) echo '<tr><td>'.e(substr($r['at']??'',0,16)).'</td><td>'.e($r['name']??'').'</td><td>'.e($r['mobile']??'').'<br>'.e($r['email']??'').'</td><td>'.e($r['looking']??'').'</td><td>'.e($r['source']??'').'</td><td>'.nl2br(e($r['message']??'')).'</td></tr>'; echo '</table></div>'; }
echo '</section>'; require 'includes/footer.php'; ?>
