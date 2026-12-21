(()=>{
const php=[...document.querySelectorAll('.top a.nav-link')].some(a=>a.getAttribute('href').includes('.php'));
const pg=n=>n+(php?'.php':'.html'),model=k=>php?'model.php?m='+k:'model-'+k+'.html',proj=k=>php?'project.php?p='+k:'project-'+k+'.html';
const TEL='+639988503714',PHONE='0998 850 3714',MAIL='rmarbella.antel@gmail.com',FB='https://www.facebook.com/share/1CUrNdGbCA/';
document.body.insertAdjacentHTML('beforeend','<button class="dh-open" aria-label="Chat with us"><i class="bi bi-chat-dots-fill"></i></button><div class="dh-veil" hidden><div class="dh-box" role="dialog" aria-label="Chat with us"></div></div>');
const veil=document.querySelector('.dh-veil'),box=veil.firstChild;
const head=(t,s)=>`<div class="dh-head"><div><b>${t}</b><small>${s}</small></div><button class="dh-x" aria-label="Close"><i class="bi bi-x-lg"></i></button></div>`;
const row=(tag,attr,i,t,s,c='')=>`<${tag} class="dh-row ${c}" ${attr}><i class="bi bi-${i}"></i><div><b>${t}</b><span>${s}</span></div></${tag}>`;
const ext='target="_blank" rel="noopener"';
function menu(){box.innerHTML=head('Chat with us','Choose how you would like to reach Dream House PH.')+'<div class="dh-list">'+
 row('button','data-go="bot"','chat','Chat with our assistant','Instant answers about projects and models','main')+
 row('a',`href="https://wa.me/${TEL.slice(1)}" ${ext}`,'whatsapp','WhatsApp',PHONE)+
 row('a',`href="viber://chat?number=%2B${TEL.slice(1)}"`,'phone-vibrate','Viber',PHONE)+
 row('a',`href="${FB}" ${ext}`,'facebook','Facebook','Send us a message on our page')+
 row('a',`href="mailto:${MAIL}"`,'envelope','Email',MAIL)+
 row('a',`href="${pg('contact')}"`,'send','Send an inquiry','Ask for current prices and availability','main')+
 row('button','data-go="share"','share','Share this page','Send Dream House PH to a friend')+'</div>'}
const L=(h,t)=>[h,t],ask=L(pg('contact'),'Send an inquiry'),call=L('tel:'+TEL,'Call '+PHONE);
const R=[
 [/price|cost|how much|magkano|presyo|payment|down|loan|financ|installment|reserv/,'Prices, availability and payment options change, so the team confirms them for you. Send an inquiry with the model you like.',[ask,call]],
 [/antel|grand village/,'Antel Grand Village is a township of about 170 hectares in General Trias, Cavite, with 8 gated villages, a clubhouse, water park, gym and commercial district.',[L(proj('antel-grand-village'),'View Antel Grand Village')]],
 [/anyana|tanza/,'Anyana Tanza is a master-planned township in Tanza, Cavite, with green spaces, community parks and lifestyle amenities.',[L(proj('anyana'),'View Anyana Tanza')]],
 [/paris/,'Paris: house and lot, 3 bedrooms, 3 baths.',[L(model('paris'),'View Paris')]],
 [/tokyo/,'Tokyo: house and lot, 3 bedrooms, 2 baths.',[L(model('tokyo'),'View Tokyo')]],
 [/new york/,'New York: house and lot, 3 bedrooms, 3 baths.',[L(model('new-york'),'View New York')]],
 [/florida/,'Florida: house and lot, specs available on request.',[L(model('florida'),'View Florida'),ask]],
 [/nevada/,'Nevada: house and lot, 3 bedrooms, 3 baths.',[L(model('nevada'),'View Nevada')]],
 [/california/,'California: house and lot, 4 bedrooms, 3 baths.',[L(model('california'),'View California')]],
 [/model|house|unit|bedroom|bahay/,'We have six house models: Paris, Tokyo, New York, Florida, Nevada and California. Type a name for details.',[L(pg('models'),'See all models')]],
 [/project|communit|where|location|saan|cavite/,'Our communities are Antel Grand Village in General Trias and Anyana Tanza, both in Cavite.',[L(pg('projects').replace('projects.php','project.php'),'View projects')]],
 [/ofw|abroad|overseas/,'Yes, you can buy from abroad. We can walk you through the process remotely.',[ask]],
 [/visit|tour|viewing|tripping/,'To arrange a site visit, call us or send an inquiry with your preferred date.',[call,ask]],
 [/video/,'You can watch our videos here.',[L(pg('videos'),'Open videos')]],
 [/contact|call|number|email|agent|person|human/,`Call ${PHONE} or email ${MAIL}.`,[call,L('mailto:'+MAIL,'Email us'),ask]],
 [/^(hi|hello|hey|kumusta|good)/,'Hello! Ask me about our communities, house models, payment or site visits.',[]],
 [/thank|salamat/,'You are welcome!',[]]];
document.body.insertAdjacentHTML('beforeend',`<section class="dh-win" role="dialog" aria-label="Dream House PH assistant" hidden>
<header><i class="dh-av bi bi-house-heart-fill"></i><div><b>Dream House PH Assistant</b><small><i class="dh-on"></i>Online · automated replies</small></div><button data-act="reset" aria-label="Restart chat" title="Restart chat"><i class="bi bi-arrow-counterclockwise"></i></button><button data-act="min" aria-label="Minimize chat" title="Minimize"><i class="bi bi-dash-lg"></i></button></header>
<form class="dh-start"><i class="bi bi-chat-dots"></i><h2>Chat with Dream House PH</h2><p>Tell us who you are and ask about communities, house models, prices or site visits.</p>
<label>Your name<input name="n" required maxlength="60" autocomplete="name" placeholder="e.g. Juan Dela Cruz"></label><label>Email address<input name="e" type="email" required maxlength="100" autocomplete="email" placeholder="you@example.com"></label>
<button>Start chat</button><small><i class="bi bi-lock"></i> Saved on this device only. We get your details if you send us a message.</small></form>
<div class="dh-chat"><div class="dh-log" aria-live="polite"></div><div class="dh-sug"><div class="dh-sh">Suggested questions<button data-s="-1" aria-label="Previous questions"><i class="bi bi-chevron-left"></i></button><button data-s="1" aria-label="More questions"><i class="bi bi-chevron-right"></i></button></div>
<div class="dh-quick">${[['buildings','Projects'],['houses','House models'],['tag','Prices'],['geo-alt','Site visit'],['airplane','Buying from abroad'],['telephone','Contact']].map(([i,t])=>`<button data-q="${t}"><i class="bi bi-${i}"></i> ${t}</button>`).join('')}</div><div class="dh-bar"><s></s></div></div>
<div class="dh-emo" hidden>${['😊','👍','🙏','🏡','❤️','🎉'].map(x=>`<button data-e="${x}">${x}</button>`).join('')}</div>
<form class="dh-form"><input placeholder="Type your question..." aria-label="Your question" maxlength="200"><button type="button" data-act="emo" aria-label="Add emoji"><i class="bi bi-emoji-smile"></i></button><button>Send</button></form>
<a class="dh-wa" target="_blank" rel="noopener">Continue on WhatsApp <i class="bi bi-arrow-right"></i></a></div></section>`);
const win=document.querySelector('.dh-win'),open_=document.querySelector('.dh-open'),$=s=>win.querySelector(s);
const log=$('.dh-log'),start=$('.dh-start'),chat=$('.dh-chat'),input=$('.dh-form input'),quick=$('.dh-quick'),emo=$('.dh-emo');
let user=null,run=0,queue=Promise.resolve();try{user=JSON.parse(localStorage.getItem('dhph-chat'))}catch(e){}
const returning=!!user?.n;
const down=()=>log.scrollTop=log.scrollHeight;
function add(cls,html){const d=document.createElement('div');d.className=cls;d.innerHTML=html;log.append(d);down();return d}
const time=()=>new Date().toLocaleTimeString([],{hour:'numeric',minute:'2-digit'});
function fill(t,text,links=[]){const m=t.querySelector('p');m.textContent=text;links.forEach(([h,l])=>{const a=document.createElement('a');a.href=h;a.textContent=l;m.append(a)});t.querySelector('small').textContent=time();down()}
function say(text,links){const id=run;queue=queue.then(()=>new Promise(done=>{if(id!==run)return done();const t=add('dh-msg dh-typing','<s></s><s></s><s></s>');
 setTimeout(()=>{if(id===run){t.className='dh-msg';t.innerHTML='<b>Dream House PH Assistant</b><p></p><small></small>';fill(t,text,links)}done()},Math.min(2200,700+text.length*7))}))}
function reply(q){fill(add('dh-msg me','<p></p><small></small>'),q);const r=R.find(x=>x[0].test(q.toLowerCase()));r?say(r[1],r[2]):say('I do not have an answer for that yet. The team can help you directly.',[call,ask])}
function view(){start.hidden=!!user;chat.hidden=!user;if(!user)return;
 $('.dh-wa').href=`https://wa.me/${TEL.slice(1)}?text=`+encodeURIComponent(`Hi, I am ${user.n} (${user.e}). I would like to ask about Dream House PH.`);
 if(!log.childElementCount){add('dh-date','').textContent=new Date().toLocaleDateString('en-PH',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
  say(`Hi ${user.n.split(' ')[0]}! I am the Dream House PH assistant. I can explain our communities, house models, prices, site visits and buying from abroad. What would you like to know?`);
  if(returning){const id=run;queue=queue.then(()=>{if(id===run)add('dh-date','').textContent='Welcome back, good to see you again.'})}}down()}
function toggle(on){win.hidden=!on;open_.classList.toggle('on',on);open_.innerHTML=`<i class="bi bi-${on?'chevron-down':'chat-dots-fill'}"></i>`;if(on){view();(user?input:start.elements.n).focus({preventScroll:true})}}
const bar=()=>{const s=$('.dh-bar s');s.style.width=quick.clientWidth/quick.scrollWidth*100+'%';s.style.marginLeft=quick.scrollLeft/quick.scrollWidth*100+'%'};
quick.onscroll=bar;
start.onsubmit=e=>{e.preventDefault();const n=start.elements.n.value.trim();if(!n)return;user={n,e:start.elements.e.value.trim()};try{localStorage.setItem('dhph-chat',JSON.stringify(user))}catch(x){}view();bar();input.focus()};
$('.dh-form').onsubmit=e=>{e.preventDefault();const v=input.value.trim();emo.hidden=true;if(v){reply(v);input.value=''}};
win.onclick=e=>{const b=e.target.closest('button');if(!b)return;const d=b.dataset;
 if(d.q)reply(d.q);if(d.s)quick.scrollBy({left:d.s*180,behavior:'smooth'});if(d.e){input.value+=d.e;emo.hidden=true;input.focus()}
 if(d.act==='emo')emo.hidden=!emo.hidden;if(d.act==='min')toggle(false);
 if(d.act==='reset'){run++;user=null;try{localStorage.removeItem('dhph-chat')}catch(x){}log.textContent='';start.reset();view()}};
const show=()=>{dispatchEvent(new Event('dh:chat'));toggle(false);menu();veil.hidden=false;box.tabIndex=-1;box.focus({preventScroll:true})},hide=()=>veil.hidden=true;
open_.onclick=()=>{hide();toggle(win.hidden);bar()};
addEventListener('click',e=>{if(e.target.closest('.m-tabs .fab')){e.preventDefault();e.stopPropagation();show()}},true);
veil.onclick=e=>{const b=e.target.closest('button,a');if(e.target===veil||b?.matches('.dh-x'))return hide();if(!b)return;
 if(b.dataset.go==='bot'){hide();toggle(true);bar()}
 if(b.dataset.go==='share'){const d={title:document.title,url:location.href};navigator.share?navigator.share(d).catch(()=>{}):navigator.clipboard?.writeText(d.url).then(()=>b.querySelector('span').textContent='Link copied')}};
addEventListener('keydown',e=>{if(e.key==='Escape'){hide();toggle(false)}});
/* swipe the chat options down to close */
let y0=null;box.addEventListener('touchstart',e=>{y0=e.target.closest('.dh-head')?e.touches[0].clientY:null},{passive:true});
box.addEventListener('touchmove',e=>{if(y0!==null){box.style.transition='none';box.style.transform=`translateY(${Math.max(0,e.touches[0].clientY-y0)}px)`}},{passive:true});
box.addEventListener('touchend',e=>{if(y0===null)return;const d=e.changedTouches[0].clientY-y0;box.style.transition=box.style.transform='';if(d>90)hide();y0=null});
})();
