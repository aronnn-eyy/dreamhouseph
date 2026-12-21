<?php require_once 'includes/functions.php'; require 'includes/videos-source.php';
if(isset($_GET['refresh'])){get_videos($VIDEOS,true); http_response_code(204); exit;}
$title='Videos'; $vids=get_videos($VIDEOS); require 'includes/header.php'; ?>
<link rel="preconnect" href="https://i.ytimg.com">
<link rel="stylesheet" href="assets/css/about.css?v=<?=filemtime(__DIR__.'/assets/css/about.css')?>">
<style>
.pre{display:none}
.stage{height:min(72vh,640px);min-height:420px;aspect-ratio:9/16;max-width:100%;margin:0 auto;position:relative;background:var(--ink);border-radius:12px;overflow:hidden;box-shadow:18px 18px 0 var(--sun)}
.stage>*,.th img{position:absolute;inset:0;width:100%;height:100%;border:0;padding:0;object-fit:cover}
.stage button{background:none;cursor:pointer}
.stage span{position:absolute;inset:0;margin:auto;width:76px;height:76px;border-radius:50%;background:var(--sun);color:var(--ink);font-size:2.6rem;display:grid;place-items:center}
.rail{display:flex;gap:1rem;overflow-x:auto;padding:4px;margin-top:2.5rem}
.th{flex:1 0 120px;max-width:180px;aspect-ratio:3/4;position:relative;border:0;padding:0;border-radius:10px;overflow:hidden;background:var(--ink);cursor:pointer;opacity:.6;transition:opacity .2s}
.th:hover,.th[aria-current=true]{opacity:1}.th[aria-current=true]{outline:4px solid var(--sun);outline-offset:-4px}
.th[aria-current=true]:after{content:"";position:absolute;inset:0;border:4px solid var(--sun);border-radius:10px}
.rail{justify-content:safe center}
.vx{display:grid;gap:2rem}.vmain{min-width:0}.rail{margin-top:0}
@media(min-width:992px){
.vsec{min-height:calc(100svh - 60px);display:flex;align-items:center}
.vx{--h:min(calc(100svh - 120px),780px,48vw);grid-template-columns:minmax(0,1fr) calc(var(--h)*.5625) calc(var(--h)*.52);align-items:center;gap:2.5rem}
.stage{height:var(--h);width:100%;min-height:0;aspect-ratio:auto}
.rail{height:var(--h);display:grid;grid-template-columns:1fr 1fr;grid-auto-rows:calc((var(--h) - 2rem)/3);gap:1rem;overflow-y:auto;overflow-x:hidden;padding:0}
.th{max-width:none;aspect-ratio:auto;opacity:.8}
.vtext h1{font-size:clamp(3rem,5.5vw,5.5rem)}
}
.stage{box-shadow:none;border-radius:8px}.th,.th[aria-current=true]:after{border-radius:6px}
.vlead{font-size:1.1rem;margin:.5rem 0 1.5rem}.vtext .vh2{font-size:1.15rem;margin:0 0 .25rem}
.vmodels{list-style:none;padding:0;margin:0 0 1.25rem;border-top:1px solid var(--line)}
.vmodels a{display:grid;grid-template-columns:6rem 1fr auto;gap:.75rem;align-items:baseline;padding:.6rem 0;border-bottom:1px solid var(--line);color:var(--ink);text-decoration:none}
.vmodels span,.vmodels small{color:#5b6670;font-size:.9rem}.vmodels a:hover b{color:var(--sea);text-decoration:underline}
.vbar{display:flex;align-items:center;gap:.5rem;margin-bottom:1rem}
.vbar button{width:40px;height:40px;border:1px solid #b9c5c5;border-radius:6px;background:#fff;color:var(--ink)}.vbar button:hover{border-color:var(--ink)}
#vcount{margin-left:.5rem}#vyt{margin-left:auto}
.vact{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem 1rem}
@media(min-width:992px){.vtext{height:var(--h);display:flex;flex-direction:column;min-height:0}.vtext h1{margin:-.12em 0 0}
.vmodels{flex:1;min-height:0;overflow-y:auto;display:flex;flex-direction:column}.vmodels li{flex:1 0 auto;display:grid}.vmodels a{align-content:center}.vctl{margin-top:auto}}
.vact a:not(.btn),#vyt{color:var(--sea);font-size:.95rem}.vact{column-gap:.7rem}
</style>
<div class="ab"><section class="py-4 vsec"><div class="container-xxl px-4">
<div class="vx">
 <div class="vtext"><h1>Videos</h1>
  <p class="vlead">Can't visit yet? Watch our walkthroughs, then tell us which home you'd like to see.</p>
  <h2 class="vh2">House models</h2>
  <ul class="vmodels"><?php foreach($MODELS as $k=>$m): ?><li><a href="model.php?m=<?=e($k)?>"><b><?=e($m[0])?></b><span><?=e($PROJECTS[$m[1]]['name'])?></span><small><?=$m[2]===null?'Ask for specs':$m[2].' bed, '.$m[3].' bath'?></small></a></li><?php endforeach; ?></ul>
  <div class="vctl">
  <?php if($vids): ?><div class="vbar">
   <button type="button" id="vprev" aria-label="Previous video"><i class="bi bi-chevron-left"></i></button>
   <button type="button" id="vnext" aria-label="Next video"><i class="bi bi-chevron-right"></i></button>
   <span id="vcount" aria-live="polite"></span><a id="vyt" target="_blank" rel="noopener">Watch on YouTube</a></div><?php endif; ?>
  <div class="vact"><a class="btn btn-warning" href="contact.php">Request a virtual tour</a><a href="tel:<?=e(SITE['tel'])?>">or call <?=e(SITE['phone'])?></a></div>
  </div></div>
 <div class="vmain"><?php if($vids): ?><div class="stage" id="stage"></div><?php else: ?><p class="lead">The videos could not be loaded right now. <a href="https://dreamhouseph.com/videos/" target="_blank" rel="noopener">Watch them on dreamhouseph.com</a>.</p><?php endif; ?></div>
<div class="rail"><?php foreach($vids as $i=>[$type,$src]): ?><button type="button" class="th" data-type="<?=e($type)?>" data-src="<?=e($src)?>" aria-label="Show video <?=$i+1?>"><?php if($type==='yt'): ?><img src="https://i.ytimg.com/vi/<?=e($src)?>/hqdefault.jpg" alt=""><?php else: ?><i class="bi bi-play-circle text-white fs-1"></i><?php endif; ?></button><?php endforeach; ?></div>
</div>
</div></section></div>
<script>
(function(){
var stage=document.getElementById('stage'),cur=0;
function list(){return Array.from(document.querySelectorAll('.th'))}
function frame(id){var f=document.createElement('iframe');f.src='https://www.youtube-nocookie.com/embed/'+id+'?autoplay=1&rel=0';f.allow='autoplay; encrypted-media; fullscreen';f.allowFullscreen=true;f.title='Video player';return f}
function show(n,play){
 var t=list(); if(!t.length||!stage)return; cur=(n+t.length)%t.length;
 var d=t[cur].dataset,el;
 t.forEach(function(b,i){b.setAttribute('aria-current',i===cur)});
 document.getElementById('vcount').textContent='Video '+(cur+1)+' of '+t.length;
 var yt=document.getElementById('vyt'); yt.hidden=d.type!=='yt'; yt.href='https://www.youtube.com/watch?v='+d.src;
 if(d.type!=='yt'){el=document.createElement('video');el.src=d.src;el.controls=true;el.autoplay=!!play}
 else if(play){el=frame(d.src)}
 else{el=document.createElement('button');el.type='button';el.setAttribute('aria-label','Play video');
  el.innerHTML='<img class="w-100 h-100" style="object-fit:cover" alt="" src="https://i.ytimg.com/vi/'+d.src+'/hqdefault.jpg"><span><i class="bi bi-play-fill"></i></span>';
  el.onclick=function(){show(cur,true)}}
 stage.replaceChildren(el);
}
list().forEach(function(b){
 b.onclick=function(){show(list().indexOf(b),true)};
 var m=b.querySelector('img'); if(!m)return;
 function check(){if(m.naturalWidth<=120){b.remove();show(0)}} /* drop dead links */
 if(m.complete)check();else{m.onload=check;m.onerror=check}
});
var p=document.getElementById('vprev'),x=document.getElementById('vnext');
if(p){p.onclick=function(){show(cur-1,true)};x.onclick=function(){show(cur+1,true)}}
show(0);
fetch('videos.php?refresh=1').catch(function(){});
})();
</script>
<?php require 'includes/footer.php'; ?>
