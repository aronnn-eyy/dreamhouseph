(()=>{
const $=s=>document.querySelector(s),ICON={success:['Done','check-circle-fill'],error:['Check this','x-circle-fill']};
const wire=t=>{const close=()=>t.remove();t.querySelector('button').onclick=close;
 if(t.classList.contains('tst-success')){const l=document.createElement('i');l.className='life';l.onanimationend=e=>{e.stopPropagation();close()};t.append(l)}};
document.querySelectorAll('.tst').forEach(wire);
function toast(type,msg){let box=$('.tsts');if(!box){box=document.createElement('div');box.className='tsts';document.body.append(box)}
 const t=document.createElement('div');t.className='tst tst-'+type;t.setAttribute('role',type==='error'?'alert':'status');
 t.innerHTML='<i class="bi bi-'+ICON[type][1]+'"></i><div><b>'+ICON[type][0]+'</b><span></span></div><button type="button" aria-label="Dismiss">&times;</button>';
 t.querySelector('span').textContent=msg;box.append(t);wire(t)}
/* outside the page wrapper, so transforms never move the pop-ups */
const box=$('.tsts');if(box)document.body.append(box);
document.querySelectorAll('[data-copy]').forEach(b=>b.onclick=()=>navigator.clipboard?.writeText(b.dataset.copy).then(()=>toast('success','Copied '+b.dataset.copy),()=>toast('error','Could not copy.'))||toast('error','Copying is not available here.'));
const f=$('#inq');if(!f)return;
const msg=$('#f-msg'),cnt=$('#cnt'),mail=$('#f-email'),fix=$('#fix');
const count=()=>cnt.textContent=msg.value.length;count();msg.oninput=count;
document.querySelectorAll('[data-sug]').forEach(b=>b.onclick=()=>{const s=b.dataset.sug;if(!msg.value.includes(s))msg.value=(msg.value.trim()+' '+s).trim().slice(0,2000);count();msg.focus()});
/* suggest a fix for common email typos */
const TYPO={'gmial.com':'gmail.com','gmai.com':'gmail.com','gamil.com':'gmail.com','gmail.con':'gmail.com','yahooo.com':'yahoo.com','yaho.com':'yahoo.com','yahoo.con':'yahoo.com','hotmial.com':'hotmail.com'};
mail.onblur=()=>{const [u,d]=mail.value.split('@'),r=TYPO[(d||'').toLowerCase()];fix.hidden=!r;if(r){fix.textContent='Did you mean '+u+'@'+r+'?';fix.onclick=()=>{mail.value=u+'@'+r;fix.hidden=true}}};
f.noValidate=true;
f.addEventListener('input',e=>e.target.classList.remove('bad'));
f.onsubmit=e=>{const bad=[...f.querySelectorAll('[data-err]')].filter(i=>{const no=!i.checkValidity()||i.value.trim().length<(i.minLength>0?i.minLength:1);i.classList.toggle('bad',no);i.setAttribute('aria-invalid',no);return no});
 $('.tsts')?.replaceChildren();
 if(bad.length){e.preventDefault();bad.forEach(i=>toast('error',i.dataset.err));bad[0].focus();return}
 const b=$('#send');b.disabled=true;b.querySelector('span').textContent='Sending…'};
addEventListener('pageshow',()=>{const b=$('#send');b.disabled=false;b.querySelector('span').textContent='Send inquiry'});
})();
