<?php
/* Sessions start only where needed (contact form, admin) so normal pages stay cacheable and never block each other. */
function sess(){if(session_status()!==PHP_SESSION_ACTIVE){session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);session_start();}}
require __DIR__.'/data.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
/* pop-up messages, top right. $type: success | error | warn. Readable without JS; toast.js adds close and timer. */
function toasts($list){$h='';foreach($list as [$type,$msg]){$t=['success'=>['Sent','check-circle-fill'],'error'=>['Check this','x-circle-fill'],'warn'=>['Warning','exclamation-triangle-fill']][$type];
 $h.='<div class="tst tst-'.$type.'" role="'.($type==='success'?'status':'alert').'"><i class="bi bi-'.$t[1].'"></i><div><b>'.$t[0].'</b><span>'.e($msg).'</span></div><button type="button" aria-label="Dismiss">&times;</button></div>';}
 return '<div class="tsts">'.$h.'</div>';}
function csrf(){sess();return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
/* $mode: 0 = lazy (default), 1 = eager, 2 = eager + high priority (the first image on screen) */
/* photos come from dreamhouseph.com: img.php downloads each one once, keeps a local copy, and serves it fast after that */
function imgurl($u){return strpos($u,IMG)===0?'img.php?p='.str_replace('%2F','/',rawurlencode(substr($u,strlen(IMG)))):$u;}
function img($u,$alt='',$mode=0){return '<img src="'.e(imgurl($u)).'" alt="'.e($alt).'" '.($mode?($mode>1?'fetchpriority="high" ':'').'loading="eager"':'loading="lazy"').' decoding="async" onerror="this.classList.add(\'broken\')">';}
function specs($m){return $m[2]===null?'Specs available on request':$m[2].' bedrooms · '.$m[3].' baths';}
function tile($h,$i,$t,$s,$d=0,$c='col-md-6 col-lg-4'){return '<div class="'.$c.'" data-a="up" style="--d:'.$d.'s"><a class="card tile h-100 text-decoration-none" href="'.e($h).'"><div class="imgw">'.img($i,$t).'<span class="plus"><i class="bi bi-plus-lg"></i></span></div><div class="card-body"><h3 class="h5">'.e($t).'</h3><p class="text-secondary mb-0">'.e($s).'</p></div></a></div>';}

/* clean line icons (24px grid, currentColor) for the projects dialog */
function ico($n,$c=''){static $P=[
 'building'=>'<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4M10 10h4M10 14h4M10 18h4"/>',
 'pin'=>'<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
 'house'=>'<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .7-1.5l7-6a2 2 0 0 1 2.6 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
 'arrow'=>'<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
 'grid'=>'<rect width="7" height="7" x="3" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="3" rx="1.5"/><rect width="7" height="7" x="14" y="14" rx="1.5"/><rect width="7" height="7" x="3" y="14" rx="1.5"/>',
 'map'=>'<path d="M14.1 5.55a2 2 0 0 0 1.79 0l3.66-1.83A1 1 0 0 1 21 4.62v12.76a1 1 0 0 1-.55.89l-4.55 2.28a2 2 0 0 1-1.79 0l-4.21-2.1a2 2 0 0 0-1.79 0l-3.66 1.83A1 1 0 0 1 3 19.38V6.62a1 1 0 0 1 .55-.89l4.55-2.28a2 2 0 0 1 1.79 0z"/><path d="M15 5.76v15"/><path d="M9 3.24v15"/>',
 'shield'=>'<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
 'x'=>'<path d="M18 6 6 18"/><path d="m6 6 12 12"/>'];
 return '<svg class="ico'.($c?' '.$c:'').'" viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($P[$n]??'').'</svg>';}
