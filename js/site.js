(()=>{
  // light / dark theme toggle (choice is saved and shared by every page)
  const KEY='calisto-theme',root=document.documentElement,mq=matchMedia('(prefers-color-scheme: dark)');
  const saved=()=>{try{return localStorage.getItem(KEY)}catch(e){return null}};
  const apply=t=>{root.setAttribute('data-theme',t);const b=document.getElementById('themeToggle');
    if(b){b.setAttribute('aria-pressed',t==='dark');b.setAttribute('aria-label','Switch to '+(t==='dark'?'light':'dark')+' theme');b.querySelector('.tt-label').textContent=t==='dark'?'Dark':'Light'}};
  apply(root.getAttribute('data-theme')||'light');
  const b=document.getElementById('themeToggle');
  if(b)b.addEventListener('click',()=>{const t=root.getAttribute('data-theme')==='dark'?'light':'dark';
    root.classList.add('theming');setTimeout(()=>root.classList.remove('theming'),600);apply(t);try{localStorage.setItem(KEY,t)}catch(e){}});
  addEventListener('storage',e=>{if(e.key===KEY&&e.newValue)apply(e.newValue)});
  mq.addEventListener&&mq.addEventListener('change',e=>{if(!saved())apply(e.matches?'dark':'light')});
})();
(()=>{
  const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

  // nav
  const nav=$('#nav');
  const onNav=()=>nav&&nav.classList.toggle('scrolled',scrollY>40);
  const burger=$('#burger');
  if(burger) burger.onclick=()=>document.body.classList.toggle('menu');
  $$('#mnav a').forEach(a=>a.addEventListener('click',()=>document.body.classList.remove('menu')));

  // marquee duplicate
  const tr=$('#track'); if(tr) tr.innerHTML+=tr.innerHTML;

  // statement: light up word by word
  const st=$('#statement'); let words=[];
  if(st){st.innerHTML=st.textContent.trim().split(/\s+/).map(w=>`<span class="w">${w}</span>`).join(' ');words=$$('#statement .w');}

  // reveal on scroll
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.12,rootMargin:'0px 0px -6% 0px'});
  $$('.rv').forEach(el=>io.observe(el));

  // counters
  const co=new IntersectionObserver(es=>es.forEach(e=>{
    if(!e.isIntersecting)return; co.unobserve(e.target);
    const el=e.target,end=+el.dataset.count,t0=performance.now(),d=1800;
    if(reduce){el.textContent=end.toLocaleString();return}
    const tick=t=>{const p=Math.min((t-t0)/d,1),k=1-Math.pow(1-p,4);el.textContent=Math.round(end*k).toLocaleString();if(p<1)requestAnimationFrame(tick)};
    requestAnimationFrame(tick);
  }),{threshold:.6});
  $$('[data-count]').forEach(el=>co.observe(el));

  // horizontal process scroller (home + process page)
  const wrap=$('#procWrap'),row=$('#procRow'),steps=$$('#procRow .step'),bar=$('#procBar'),num=$('#procNum');
  if(wrap) wrap.style.setProperty('--steps',steps.length);

  const heroImg=$('#heroImg');
  const px=$$('[data-parallax]');

  const frame=()=>{
    onNav();
    const vh=innerHeight;
    if(heroImg&&scrollY<vh*1.2) heroImg.style.transform=`translate3d(0,${scrollY*.25}px,0) scale(1)`;
    px.forEach(img=>{const r=img.parentElement.getBoundingClientRect();if(r.bottom<0||r.top>vh)return;const c=(r.top+r.height/2-vh/2)/vh;img.style.transform=`translate3d(0,${c*-400*(+img.dataset.parallax)}px,0)`});
    if(st){const sr=st.getBoundingClientRect();const sp=Math.min(Math.max((vh*.85-sr.top)/(sr.height+vh*.35),0),1);const lit=Math.floor(sp*words.length);words.forEach((w,i)=>w.classList.toggle('on',i<lit));}
    if(wrap){
      const wr=wrap.getBoundingClientRect();const total=wr.height-vh;const p=Math.min(Math.max(-wr.top/total,0),1);
      const max=Math.max(0,row.scrollWidth-innerWidth);
      row.style.transform=`translate3d(${-p*max}px,0,0)`;
      bar.style.transform=`scaleX(${p})`;
      const active=Math.min(steps.length-1,Math.floor(p*steps.length*.999));
      num.textContent=String(active+1).padStart(2,'0');
      steps.forEach((s,i)=>s.classList.toggle('on',i<=active));
    }
  };
  let ticking=false;
  addEventListener('scroll',()=>{if(!ticking){ticking=true;requestAnimationFrame(()=>{frame();ticking=false})}},{passive:true});
  addEventListener('resize',frame);
  frame();

  // lightbox
  const lbItems=$$('[data-lb]');
  if(lbItems.length){
    const lb=document.createElement('div');lb.className='lb';lb.innerHTML='<img alt=""><button aria-label="Close">✕</button>';document.body.appendChild(lb);
    const close=()=>lb.classList.remove('on');
    lb.onclick=e=>{if(e.target!==lb.querySelector('img'))close()};
    addEventListener('keydown',e=>{if(e.key==='Escape')close()});
    lbItems.forEach(el=>el.addEventListener('click',()=>{lb.querySelector('img').src=el.dataset.lb;lb.classList.add('on')}));
  }

  // cursor glow
  const g=$('#glow');
  if(g&&matchMedia('(pointer:fine)').matches&&!reduce){
    let x=-999,y=-999,cx=x,cy=y;
    addEventListener('mousemove',e=>{x=e.clientX;y=e.clientY});
    const loop=()=>{cx+=(x-cx)*.12;cy+=(y-cy)*.12;g.style.left=cx+'px';g.style.top=cy+'px';requestAnimationFrame(loop)};loop();
  } else if(g) g.remove();
})();
