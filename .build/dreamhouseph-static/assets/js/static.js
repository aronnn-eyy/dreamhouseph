(()=>{
const INFO={"model-paris.html": ["antel-grand-village", 3], "model-tokyo.html": ["anyana", 3], "model-new-york.html": ["anyana", 3], "model-florida.html": ["antel-grand-village", null], "model-nevada.html": ["antel-grand-village", 3], "model-california.html": ["antel-grand-village", 4]},EMAIL="rmarbella.antel@gmail.com";
const q=new URLSearchParams(location.search);
/* house model filters */
const sel=document.querySelector('select[name=project]'),bed=document.querySelector('select[name=beds]');
if(sel&&bed){sel.value=q.get('project')||'';bed.value=q.get('beds')||bed.options[0].value;
 sel.form.action='models.html';
 document.querySelectorAll('main .tile').forEach(a=>{const i=INFO[a.getAttribute('href')];if(i)a.parentElement.hidden=!!((q.get('project')&&i[0]!==q.get('project'))||(q.get('beds')&&String(i[1])!==q.get('beds')))})}
/* inquiry form: no server, so it opens the visitor's email app */
const f=document.getElementById('inq');if(!f)return;
const k=q.get('model')||q.get('project');if(k)f.elements.message.value='I am interested in '+k.replace(/-/g,' ').replace(/\b\w/g,c=>c.toUpperCase())+(q.get('model')?' model.':'.');
f.addEventListener('submit',e=>{if(e.defaultPrevented)return;e.preventDefault();const d=new FormData(f);
 const body=['name','email','mobile','looking','source','message'].map(n=>n+': '+d.get(n)).join('\n');
 location.href='mailto:'+EMAIL+'?subject='+encodeURIComponent('Inquiry from '+d.get('name'))+'&body='+encodeURIComponent(body);
 const b=document.getElementById('send');b.disabled=false;b.querySelector('span').textContent='Send inquiry';
 document.querySelector('.tsts')?.remove();
 document.body.insertAdjacentHTML('beforeend','<div class="tsts"><div class="tst tst-success" role="status"><i class="bi bi-envelope-check"></i><div><b>Almost done</b><span>Press Send in your email app to deliver your inquiry.</span></div><button type="button" aria-label="Dismiss" onclick="this.closest(\'.tsts\').remove()">&times;</button></div></div>')});
})();
