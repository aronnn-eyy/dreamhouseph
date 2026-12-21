(()=>{
const links=[...document.querySelectorAll('.top a.nav-link')];if(!links.length)return;
const php=links.some(a=>a.getAttribute('href').includes('.php'));
const pg=n=>n+(php?'.php':'.html'),model=k=>php?'model.php?m='+k:'model-'+k+'.html',proj=k=>php?'project.php?p='+k:'project-'+k+'.html';
const file=location.pathname.split('/').pop()||pg('index');
const add=(pos,html)=>document.body.insertAdjacentHTML(pos,html);
const is=n=>file.startsWith(n)?' class="on"':'';
add('afterbegin',`<header class="m-ui m-bar"><a class="m-brand" href="${pg('index')}"><img src="${document.querySelector('.top .mini img').getAttribute('src')}" alt="Dream House PH"></a><button class="m-sq" data-m="search" aria-label="Search"><i class="bi bi-search"></i></button></header>`);
add('beforeend',`<nav class="m-ui m-tabs" aria-label="Main"><a href="${pg('index')}"${is('index')}><i class="bi bi-house-door-fill"></i>Home</a><button data-bs-toggle="modal" data-bs-target="#projectsModal"${is('project')}><i class="bi bi-buildings"></i>Projects</button><a class="fab" href="${pg('contact')}"><i class="bi bi-chat-dots-fill"></i>Inquire</a><a href="${pg('models')}"${is('model')}><i class="bi bi-houses"></i>Models</a><button data-m="menu" aria-expanded="false"><i class="bi bi-list"></i>Menu</button></nav><div class="m-ui"><div class="m-sheet"></div></div>`);
const sheet=document.querySelector('.m-sheet');let mode='';
const row=(h,t,i)=>`<a href="${h}"><i class="bi bi-${i}"></i>${t}</a>`;
const all=links.map(a=>row(a.getAttribute('href'),a.textContent.trim(),'chevron-right')).join('');
const extra=row(proj('antel-grand-village'),'Antel Grand Village, General Trias','buildings')+row(proj('anyana'),'Anyana Tanza','buildings')+['paris','tokyo','new-york','florida','nevada','california'].map(k=>row(model(k),k.replace(/-/g,' ').replace(/\b\w/g,c=>c.toUpperCase())+' model','house')).join('');
const menuBtn=document.querySelector('[data-m=menu]'),tabs=[...document.querySelectorAll('.m-tabs>*')],was=tabs.find(t=>t.classList.contains('on'));
const item=(h,t,i,s)=>`<a href="${h}"${file===h?' class="cur" aria-current="page"':''}><i class="bi bi-${i}"></i><span><b>${t}</b><small>${s}</small></span><i class="bi bi-chevron-right"></i></a>`;
const meta={index:['house-door','Featured homes and communities'],about:['info-circle','Who we are'],videos:['camera-video','Tours and walkthroughs'],models:['houses','Compare house designs'],contact:['telephone','Send us an inquiry']};
const menu=()=>'<div class="m-grab"></div>'+links.map(a=>{const h=a.getAttribute('href'),m=meta[h.split('.')[0]]||['chevron-right',''];return item(h,a.textContent.trim(),m[0],m[1])}).join('')+
 '<div class="m-act"><a href="tel:+639988503714"><i class="bi bi-telephone-fill"></i>Call</a><a href="https://wa.me/639988503714" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i>WhatsApp</a><a href="mailto:rmarbella.antel@gmail.com"><i class="bi bi-envelope-fill"></i>Email</a></div>';
function open(m){mode=mode===m?'':m;sheet.classList.toggle('show',!!mode);document.body.style.overflow=mode?'hidden':'';
 const isMenu=mode==='menu';menuBtn.setAttribute('aria-expanded',isMenu);menuBtn.innerHTML=`<i class="bi bi-${isMenu?'x-lg':'list'}"></i>${isMenu?'Close':'Menu'}`;
 tabs.forEach(t=>t.classList.toggle('on',isMenu?t===menuBtn:t===was));
 if(isMenu)sheet.innerHTML=menu();
 if(mode==='search'){sheet.innerHTML='<input type="search" placeholder="Search projects, models, pages" aria-label="Search">'+extra+all;const q=sheet.querySelector('input');q.oninput=()=>sheet.querySelectorAll('a').forEach(a=>a.hidden=!a.textContent.toLowerCase().includes(q.value.toLowerCase()));setTimeout(()=>q.focus(),80)}
 [...sheet.children].forEach((c,i)=>c.style.setProperty('--i',Math.min(i,8)))}
document.querySelectorAll('[data-m]').forEach(b=>b.onclick=()=>open(b.dataset.m));
const close=()=>{if(mode)open(mode)};
addEventListener('dh:chat',close);document.querySelector('.m-tabs [data-bs-toggle=modal]').addEventListener('click',close);
addEventListener('keydown',e=>{if(e.key==='Escape'&&mode)open(mode)});
})();
