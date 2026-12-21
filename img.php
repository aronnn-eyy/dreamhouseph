<?php
/* Local cache for the photos hosted on dreamhouseph.com.
   First request downloads the photo into storage/cache, every later request is served from disk
   with long browser caching, so refreshing no longer waits on the remote site. */
require_once __DIR__.'/includes/data.php';
$p=(string)($_GET['p']??'');
if(!preg_match('~^[A-Za-z0-9/_.-]{3,200}$~',$p)||strpos($p,'..')!==false||!preg_match('~\.(jpe?g|png|webp|gif)$~i',$p)){http_response_code(400);exit;}
$ext=strtolower(pathinfo($p,PATHINFO_EXTENSION)); $types=['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp','gif'=>'image/gif'];
$dir=__DIR__.'/storage/cache'; if(!is_dir($dir))@mkdir($dir,0775,true);
$f=$dir.'/'.md5($p).'.'.$ext; $fail=$f.'.fail';
if(!is_file($f)||filesize($f)<200){
 if(is_file($fail)&&time()-filemtime($fail)<60){ header('Location: '.IMG.$p,true,302); exit; }   /* remote was down a moment ago: do not wait again */
 set_time_limit(30); $url=IMG.$p; $data=false;
 if(function_exists('curl_init')){
  foreach([true,false] as $verify){   /* XAMPP on Windows often has no CA bundle, so retry once without verification (this host only) */
   $c=curl_init($url); curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_FOLLOWLOCATION=>1,CURLOPT_MAXREDIRS=>3,CURLOPT_CONNECTTIMEOUT=>6,CURLOPT_TIMEOUT=>20,CURLOPT_USERAGENT=>'Mozilla/5.0 DreamHousePH-cache',CURLOPT_SSL_VERIFYPEER=>$verify,CURLOPT_SSL_VERIFYHOST=>$verify?2:0]);
   $d=curl_exec($c); $code=curl_getinfo($c,CURLINFO_HTTP_CODE); curl_close($c);
   if($d!==false&&$code===200){$data=$d;break;} if($code>=400)break;
  }
 }
 if($data===false&&ini_get('allow_url_fopen')){ $ctx=stream_context_create(['http'=>['timeout'=>15,'user_agent'=>'Mozilla/5.0 DreamHousePH-cache'],'ssl'=>['verify_peer'=>false,'verify_peer_name'=>false]]); $d=@file_get_contents($url,false,$ctx); if($d!==false)$data=$d; }
 if($data===false||strlen($data)<200||strlen($data)>12000000||@getimagesizefromstring($data)===false){ @touch($fail); header('Location: '.IMG.$p,true,302); exit; }
 $tmp=$f.'.'.bin2hex(random_bytes(4)).'.tmp'; file_put_contents($tmp,$data); @rename($tmp,$f); @unlink($fail);
}
$etag='"'.md5_file($f).'"'; header('ETag: '.$etag); header('Cache-Control: public, max-age=2592000'); header('Content-Type: '.$types[$ext]); header('X-Content-Type-Options: nosniff');
if(($_SERVER['HTTP_IF_NONE_MATCH']??'')===$etag){http_response_code(304);exit;}
header('Content-Length: '.filesize($f)); readfile($f);
