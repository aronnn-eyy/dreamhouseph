const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)],RM=matchMedia('(prefers-reduced-motion:reduce)').matches;
const hidePre=()=>{$('.pre')?.classList.add('done');try{sessionStorage.setItem('dhph-pre',1)}catch(e){}};addEventListener('load',()=>setTimeout(hidePre,300));setTimeout(hidePre,1200);
/* header shrink, back to top, parallax */
const hdr=$(".top"),tt=$('.totop'),bn=$$('.banner .trk'),HOME=document.body.classList.contains('home'),SL=$('.slider');let tick=0,lastS=null,lastT=null;
function onScroll(){tick=0;const y=scrollY,small=HOME&&SL?SL.getBoundingClientRect().bottom<=hdr.offsetHeight+2:y>4,show=y>500;
 if(SL&&!RM)SL.style.setProperty('--p',Math.min(Math.max(y/SL.offsetHeight,0),1).toFixed(3));
 if(small!==lastS){hdr.classList.toggle('small',small);lastS=small}if(show!==lastT){tt?.classList.toggle('show',show);lastT=show}
 if(!RM){const H=innerHeight,m=[];bn.forEach(i=>{const r=i.parentElement.getBoundingClientRect();if(r.bottom>0&&r.top<H)m.push([i,(r.top+r.height/2-H/2)*-.12])});m.forEach(([i,v])=>{i.style.transform='translate3d(0,'+v+'px,0)'})}}
addEventListener('scroll',()=>{if(!tick)tick=requestAnimationFrame(onScroll)},{passive:true});onScroll();
tt?.addEventListener('click',()=>scrollTo({top:0,behavior:'smooth'}));
/* scroll reveal + counters: a whole page reveals as soon as it starts sliding in */
const count=c=>{if(c.dataset.done)return;c.dataset.done=1;const to=+c.dataset.n,t0=performance.now();(function f(t){const p=Math.min((t-t0)/1400,1);c.textContent=Math.round(to*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(f)})(t0)};
const reveal=el=>{el.classList.add('in');io.unobserve(el);$$('[data-n]',el).concat(el.dataset.n?[el]:[]).forEach(count)};
const io=new IntersectionObserver(es=>es.forEach(e=>{if(!e.isIntersecting)return;if(e.target.classList.contains('snap')){$$('[data-a]',e.target).forEach(reveal);io.unobserve(e.target)}else reveal(e.target)}),{rootMargin:'0px 0px -8% 0px'});
$$('[data-a]').forEach(el=>io.observe(el));$$('.snap').forEach(el=>io.observe(el));
setTimeout(()=>$$('[data-a]:not(.in)').forEach(el=>{const r=el.getBoundingClientRect();if(r.top<innerHeight&&r.bottom>0)reveal(el)}),1500); /* safety net: never leave something on screen invisible */
/* hero slider */
const sl=$('.slider');if(sl){const S=$$('.slide',sl),D=$$('.dots button',sl);let i=0,T;
 const go=n=>{S[i].classList.remove('on');D[i].classList.remove('on');i=(n+S.length)%S.length;S[i].classList.add('on');D[i].classList.add('on')};
 const play=()=>{clearInterval(T);if(!RM)T=setInterval(()=>{if(!document.hidden)go(i+1)},6500)};
 $('.next',sl).onclick=()=>{go(i+1);play()};$('.prev',sl).onclick=()=>{go(i-1);play()};D.forEach((d,n)=>d.onclick=()=>{go(n);play()});
 sl.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse')clearInterval(T)});sl.addEventListener('pointerleave',e=>{if(e.pointerType==='mouse')play()});
 let x0;sl.addEventListener('touchstart',e=>x0=e.touches[0].clientX,{passive:true});sl.addEventListener('touchend',e=>{const d=e.changedTouches[0].clientX-x0;if(Math.abs(d)>50){go(i+(d<0?1:-1));play()}});
 addEventListener('keydown',e=>{if(e.defaultPrevented||e.altKey||e.ctrlKey||e.metaKey||e.shiftKey||(e.key!=='ArrowRight'&&e.key!=='ArrowLeft'))return;
  if(/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName)||document.body.classList.contains('modal-open')||$('.lightbox'))return;
  const r=sl.getBoundingClientRect();if(r.bottom<innerHeight*.5||r.top>innerHeight*.5)return;go(i+(e.key==='ArrowRight'?1:-1));play()});play()}
/* testimonial slider */
const ts=$$('.tslider .t');if(ts.length){let k=0;setInterval(()=>{ts[k].classList.remove('on');k=(k+1)%ts.length;ts[k].classList.add('on')},5500)}
/* payment calculator */
const g=id=>document.getElementById(id);
function calc(){const P=Math.max(0,+g('price').value),d=Math.min(Math.max(+g('down').value,0),100)/100,r=Math.max(0,+g('rate').value)/1200,n=Math.max(0,Math.round(+g('yrs').value*12)),L=P*(1-d);const m=!P||!n?0:(r?L*r/(1-Math.pow(1+r,-n)):L/n);g('out').textContent='₱'+Math.round(m).toLocaleString('en-PH')}
['price','down','rate','yrs'].forEach(i=>g(i)?.addEventListener('input',calc));
/* lightbox */
$$('a.lb').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();const d=document.createElement('div'),im=new Image(),x=document.createElement('button');
 d.className='lightbox';d.setAttribute('role','dialog');d.setAttribute('aria-modal','true');d.setAttribute('aria-label','Image preview');im.src=a.href;im.alt='';
 x.type='button';x.className='lbx';x.setAttribute('aria-label','Close');x.innerHTML='&times;';d.append(im,x);
 const k=ev=>{if(ev.key==='Escape')close()},close=()=>{d.remove();removeEventListener('keydown',k);document.documentElement.style.overflow='';a.focus({preventScroll:true})};
 d.onclick=close;addEventListener('keydown',k);document.documentElement.style.overflow='hidden';document.body.append(d);x.focus()}));

/* first screen = exactly one viewport: slider fills what logo bar + menu bar leave */
const nvb=$('.top');function chrome(){document.documentElement.style.setProperty('--navh',nvb.offsetHeight+'px');document.documentElement.style.setProperty('--chrome',nvb.offsetHeight+'px')}
addEventListener('resize',chrome);addEventListener('load',chrome);chrome();document.fonts?.ready.then(chrome);
$('#projectsModal')?.addEventListener('show.bs.modal',()=>{const c=bootstrap.Collapse.getInstance($('#nv'));c&&c.hide()});

/* page dots for the full-page home */
document.documentElement.style.setProperty('--navh',nvb.offsetHeight+'px');
const pgEls=$$('.snap');if(document.documentElement.classList.contains('snapx')&&pgEls.length){
 const pages=[{el:$('.slider'),t:'Home',go:()=>animateTo(0)},...pgEls.map(el=>({el,t:el.dataset.title||'',go:()=>animateTo(Math.round(el.getBoundingClientRect().top+scrollY-nvb.offsetHeight))}))];
 const pn=document.createElement('nav');pn.className='pager';pn.setAttribute('aria-label','Pages');
 const bs=pages.map(x=>{const b=document.createElement('button');b.title=x.t;b.setAttribute('aria-label','Go to '+x.t);b.onclick=x.go;pn.append(b);return b});document.body.append(pn);
 const io2=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){const n=pages.findIndex(x=>x.el===e.target);bs.forEach((b,k)=>b.classList.toggle('on',k===n))}}),{rootMargin:'-48% 0px -48% 0px'});
 pages.forEach(x=>io2.observe(x.el))}

/* page transitions: Chromium/Safari use native cross-document view transitions (see CSS). Others get this fade. */
if(document.documentElement.classList.contains('pt')){
 const H=document.documentElement;
 addEventListener('click',e=>{if(e.defaultPrevented||e.button||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;
  const a=e.target.closest?.('a[href]');if(!a||(a.target&&a.target!=='_self')||a.hasAttribute('download')||a.classList.contains('lb')||a.dataset.bsToggle)return;
  const u=new URL(a.href,location.href);if(!/^https?:$/.test(u.protocol)||u.origin!==location.origin)return;
  if(u.pathname===location.pathname&&u.search===location.search)return;
  e.preventDefault();if(!RM)H.classList.add('leaving');setTimeout(()=>{location.href=u.href},RM?0:260);setTimeout(()=>H.classList.remove('leaving'),3500)});
 addEventListener('pageshow',e=>{if(e.persisted)H.classList.remove('leaving')}); /* back button (bfcache) must not show a faded page */
}

/* navbar: gold underline slides to the hovered / focused link and rests on the current page */
(()=>{const ul=$('.top .navbar-nav');if(!ul)return;const bar=$('.top'),ind=document.createElement('span'),mq=matchMedia('(min-width:992px)');
 ind.className='nv-ind still';ul.prepend(ind);const links=$$('.nav-link',ul),act=links.find(l=>l.classList.contains('active'))||null;
 const to=l=>{if(!l){ind.style.opacity=0;return}ind.style.opacity=1;ind.style.width=l.offsetWidth+'px';ind.style.transform='translate('+l.offsetLeft+'px,'+(l.offsetTop+l.offsetHeight-2)+'px)'};
 const sync=still=>{if(!mq.matches){bar.classList.remove('nvready');return}bar.classList.add('nvready');if(still)ind.classList.add('still');to(act);if(still)requestAnimationFrame(()=>requestAnimationFrame(()=>ind.classList.remove('still')))};
 links.forEach(l=>{l.addEventListener('pointerenter',()=>mq.matches&&to(l));l.addEventListener('focus',()=>mq.matches&&to(l));l.addEventListener('blur',()=>mq.matches&&to(act))});
 ul.addEventListener('pointerleave',()=>mq.matches&&to(act));
 mq.addEventListener?.('change',()=>sync(true));addEventListener('resize',()=>sync(true));addEventListener('load',()=>sync(true));document.fonts?.ready.then(()=>sync(true));sync(true)})();

/* ===== animated page-to-page scrolling (home): wheel, arrow / page keys, the arrow cue and the page dots all glide with the same easing ===== */
let busy=false,quiet=false,lastW=0;
const ease=t=>t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2;
function animateTo(y,dur){const H=document.documentElement,max=H.scrollHeight-innerHeight;y=Math.max(0,Math.min(y,max));const y0=scrollY,d=y-y0;if(Math.abs(d)<2)return;
 if(RM){scrollTo(0,y);return}
 const D=dur||Math.min(1200,Math.max(700,Math.abs(d)*.85)),t0=performance.now();busy=true;H.classList.add('anim');
 (function f(t){const p=Math.min((t-t0)/D,1);scrollTo(0,y0+d*ease(p));if(p<1)requestAnimationFrame(f);else{H.classList.remove('anim');busy=false;quiet=true;lastW=performance.now()}})(t0)}
$('.cue')?.addEventListener('click',e=>{const t=$('#welcome');if(!t)return;e.preventDefault();animateTo(Math.round(t.getBoundingClientRect().top+scrollY-nvb.offsetHeight))});
if(document.documentElement.classList.contains('snapx')){
 const DESK=matchMedia('(min-width:992px) and (min-height:640px)'),blocked=()=>document.body.classList.contains('modal-open')||$('.lightbox');
 const stops=()=>{const max=document.documentElement.scrollHeight-innerHeight,a=[0,...$$('.snap').map(el=>Math.round(el.getBoundingClientRect().top+scrollY-nvb.offsetHeight)),max].map(v=>Math.max(0,Math.min(v,max))).sort((x,y)=>x-y);return a.filter((v,i)=>!i||v-a[i-1]>6)};
 /* go to the next / previous page when it is about one screen away; inside a taller page the browser scrolls normally */
 const step=dir=>{const s=stops(),y=scrollY,t=dir>0?s.find(v=>v>y+6):[...s].reverse().find(v=>v<y-6);if(t==null||Math.abs(t-y)>innerHeight*1.05)return false;animateTo(t);return true};
 addEventListener('wheel',e=>{if(!DESK.matches||RM||e.ctrlKey||blocked()||e.target.closest?.('.modal,.dropdown-menu'))return;
  const now=performance.now(),gap=now-lastW;lastW=now;
  if(busy){e.preventDefault();return}
  if(quiet){if(gap>130)quiet=false;else{e.preventDefault();return}} /* ignore the trackpad's inertia tail after a glide */
  if(Math.abs(e.deltaY)<2)return;
  if(step(e.deltaY>0?1:-1))e.preventDefault()},{passive:false});
 addEventListener('keydown',e=>{if(e.defaultPrevented||e.altKey||e.ctrlKey||e.metaKey||e.shiftKey||!DESK.matches||RM||blocked())return;
  const k=e.key;if(k!=='ArrowDown'&&k!=='ArrowUp'&&k!=='PageDown'&&k!=='PageUp')return;
  if(/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName))return;
  if(busy){e.preventDefault();return}if(step(/Down/.test(k)?1:-1))e.preventDefault()})}
