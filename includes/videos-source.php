<?php
/* Videos shown on videos.php. Manual $VIDEOS in data.php wins; otherwise they are read from the live page and cached for 6 hours. */
function parse_videos($html){
 $html=str_replace('\\/','/',$html); $out=[];
 $re='~(?:youtube(?:-nocookie)?\.com/(?:embed/|shorts/|watch\?v=)|youtu\.be/|i\.ytimg\.com/vi(?:_webp)?/|data-(?:video-?id|youtube-id)=["\'])([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])|<lite-youtube[^>]*?videoid=["\']([A-Za-z0-9_-]{11})~i';
 preg_match_all($re,$html,$m,PREG_SET_ORDER);
 foreach($m as $x){$id=!empty($x[2])?$x[2]:$x[1]; if($id!=='videoseries')$out[$id]=['yt',$id];}
 preg_match_all('~https://dreamhouseph\.com/wp-content/uploads/[^"\'\s<>?]+\.mp4~i',$html,$f);
 foreach($f[0] as $u)$out[$u]=['mp4',$u];
 return array_values($out);
}
function get_videos($manual,$refresh=false){
 if($manual){$v=[]; foreach($manual as $m)$v=array_merge($v,parse_videos($m[1]??'')); return $v;}
 $dir=__DIR__.'/../storage/cache'; if(!is_dir($dir))@mkdir($dir,0775,true); $f=$dir.'/videos.json';
 $old=is_file($f)?(json_decode(file_get_contents($f),true)?:[]):[];
 if($old&&(!$refresh||time()-filemtime($f)<21600))return $old; /* saved list shows at once; refreshing happens in the background */
 $url='https://dreamhouseph.com/videos/'; $html=false;
 if(function_exists('curl_init')){
  foreach([true,false] as $verify){ /* XAMPP on Windows often has no CA bundle */
   $c=curl_init($url); curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>1,CURLOPT_FOLLOWLOCATION=>1,CURLOPT_CONNECTTIMEOUT=>6,CURLOPT_TIMEOUT=>20,CURLOPT_ENCODING=>'',CURLOPT_USERAGENT=>'Mozilla/5.0',CURLOPT_SSL_VERIFYPEER=>$verify,CURLOPT_SSL_VERIFYHOST=>$verify?2:0]);
   $html=curl_exec($c); $code=curl_getinfo($c,CURLINFO_HTTP_CODE); curl_close($c);
   if($html!==false&&$code===200)break; $html=false;
  }
 }
 $new=$html?parse_videos($html):[];
 if($new){file_put_contents($f,json_encode($new),LOCK_EX); return $new;}
 return $old;
}
