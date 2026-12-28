(()=>{
  // Contact form: field validation, reCAPTCHA and AJAX submit
  const form=document.getElementById('contactForm'); if(!form) return;
  const status=document.getElementById('formStatus');
  const btn=form.querySelector('button[type=submit]');
  const nameRe=/^[A-Za-zÀ-ɏ\u0900-\u097F\u0A80-\u0AFF][A-Za-zÀ-ɏ\u0900-\u097F\u0A80-\u0AFF\s.'-]{1,59}$/;
  const rules={
    first_name:v=>!v?'Please enter your first name.':!nameRe.test(v)?'Please enter a valid first name.':'',
    last_name:v=>!v?'Please enter your last name.':!nameRe.test(v)?'Please enter a valid last name.':'',
    phone:v=>{if(!v)return '';const d=v.replace(/\D/g,'');return(!/^\+?[0-9\s().-]{7,25}$/.test(v)||d.length<7||d.length>15)?'Please enter a valid phone number.':''},
    email:v=>!v?'Please enter your email address.':!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)?'Please enter a valid email address.':'',
    subject:v=>v.length>150?'Subject must be 150 characters or fewer.':'',
    message:v=>!v?'Please tell us about your requirement.':v.length<10?'Please write at least 10 characters.':v.length>3000?'Message must be 3000 characters or fewer.':''
  };
  const errEl=n=>document.getElementById('err-'+n);
  const setErr=(n,msg)=>{
    const e=errEl(n); if(e) e.textContent=msg||'';
    const f=form.elements[n]; if(f&&f.closest){const w=f.closest('.f'); if(w) w.classList.toggle('has-error',!!msg); f.setAttribute('aria-invalid',msg?'true':'false')}
  };
  const checkField=n=>{const el=form.elements[n];const msg=rules[n](el.value.trim());setErr(n,msg);return !msg};
  Object.keys(rules).forEach(n=>{
    const el=form.elements[n];
    el.addEventListener('blur',()=>checkField(n));
    el.addEventListener('input',()=>{if(el.closest('.f').classList.contains('has-error'))checkField(n)});
  });

  // reCAPTCHA (rendered explicitly so it can follow the light/dark theme)
  const box=document.getElementById('recaptchaBox'); const siteKey=box&&box.dataset.sitekey;
  let widget=null;
  const themeNow=()=>document.documentElement.getAttribute('data-theme')==='dark'?'dark':'light';
  const renderCaptcha=()=>{
    if(!box||!window.grecaptcha||!grecaptcha.render) return;
    box.innerHTML='<div></div>';
    widget=grecaptcha.render(box.firstChild,{sitekey:siteKey,theme:themeNow(),callback:()=>setErr('recaptcha',''),'expired-callback':()=>{}});
  };
  window.onRecaptchaLoad=()=>grecaptcha.ready(renderCaptcha);
  if(window.grecaptcha&&grecaptcha.render) window.onRecaptchaLoad();
  let lastTheme=themeNow();
  new MutationObserver(()=>{const t=themeNow();if(t!==lastTheme){lastTheme=t;if(widget!==null)renderCaptcha()}}).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});

  const showStatus=(ok,msg)=>{status.hidden=false;status.className='form-status '+(ok?'ok':'bad');status.textContent=msg;status.scrollIntoView({block:'nearest',behavior:'smooth'})};

  form.addEventListener('submit',async e=>{
    e.preventDefault(); status.hidden=true;
    let ok=true,first=null;
    Object.keys(rules).forEach(n=>{if(!checkField(n)){ok=false;if(!first)first=form.elements[n]}});
    const token=window.grecaptcha&&widget!==null?grecaptcha.getResponse(widget):'';
    if(!token){setErr('recaptcha','Please tick "I\'m not a robot".');ok=false;if(!first)first=box}
    else setErr('recaptcha','');
    if(!ok){if(first&&first.focus)first.focus({preventScroll:false});return}
    btn.disabled=true;const label=btn.innerHTML;btn.innerHTML='Sending…';
    try{
      const res=await fetch(form.getAttribute('action'),{method:'POST',body:new FormData(form),headers:{'Accept':'application/json'}});
      let data={};try{data=await res.json()}catch(_){}
      if(res.ok&&data.ok){
        showStatus(true,data.message||'Thank you! Your message has been sent.');
        form.reset();Object.keys(rules).forEach(n=>setErr(n,''));
        if(widget!==null)grecaptcha.reset(widget);
      }else{
        if(data.errors)Object.keys(data.errors).forEach(n=>setErr(n,data.errors[n]));
        showStatus(false,data.message||'Something went wrong. Please try again.');
        if(widget!==null)grecaptcha.reset(widget);
      }
    }catch(err){showStatus(false,'Network error. Please check your connection and try again.')}
    btn.disabled=false;btn.innerHTML=label;
  });
})();
