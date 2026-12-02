
/* Общий скрипт сайта. Меню, виджеты и формы подключаются на всех страницах; прайс и портфолио необязательны. */
(function(){
  var body=document.body;

  /* НАЧАЛО: мобильное меню — открытие, закрытие, подменю и блокировка прокрутки. */
  /* ---- Mobile menu panel ---- */
  var burger=document.getElementById('burger'), panel=document.getElementById('m-panel'), mOverlay=document.getElementById('m-overlay');
  function setPanel(open){
    panel.hidden=!open; mOverlay.hidden=!open;
    burger.setAttribute('aria-expanded',String(open));
    body.classList.toggle('locked',open);
    if(open){ setFab(false); document.getElementById('m-close').focus(); } else { burger.focus(); }
  }
  burger.addEventListener('click',function(){ setPanel(true); });
  document.getElementById('m-close').addEventListener('click',function(){ setPanel(false); });
  mOverlay.addEventListener('click',function(){ setPanel(false); });
  panel.querySelectorAll('button.m-item').forEach(function(btn){
    btn.addEventListener('click',function(){
      var sub=document.getElementById(btn.getAttribute('aria-controls'));
      var open=sub.hidden; sub.hidden=!open; btn.setAttribute('aria-expanded',String(open));
    });
  });
  panel.querySelectorAll('a').forEach(function(a){ a.addEventListener('click',function(){ setPanel(false); }); });
  /* При переходе к ценам раскрываем существующий прайс до создания отдельной страницы. */
  document.querySelectorAll('.nav a[href="#table-open"], .panel a[href="#table-open"], .footer a[href="#table-open"]').forEach(function(a){ a.addEventListener('click',function(){ var b=document.getElementById('table-open'); if(b && b.getAttribute('aria-expanded')==='false') b.click(); }); });
  /* При смене ширины экрана закрываем мобильную панель. */
  matchMedia('(min-width:1280px)').addEventListener('change',function(e){ if(e.matches && !panel.hidden) setPanel(false); });

  /* КОНЕЦ: мобильное меню. НАЧАЛО: выпадающие списки настольного меню. */
  /* ---- Desktop dropdowns: hover via CSS, click/keyboard via class ---- */
  var subs=document.querySelectorAll('.nav .has-sub');
  subs.forEach(function(li){
    var btn=li.querySelector('button[aria-controls]');
    btn.addEventListener('click',function(e){
      e.stopPropagation();
      var open=!li.classList.contains('open');
      subs.forEach(function(o){ o.classList.remove('open'); o.querySelector('button[aria-controls]').setAttribute('aria-expanded','false'); });
      li.classList.toggle('open',open); btn.setAttribute('aria-expanded',String(open));
    });
    li.addEventListener('mouseleave',function(){ li.classList.remove('open'); btn.setAttribute('aria-expanded','false'); });
    /* Закрытие выпадающего меню после выбора ссылки. */
    li.querySelectorAll('.dropdown a').forEach(function(a){ a.addEventListener('click',function(){ li.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }); });
  });
  document.addEventListener('click',function(e){
    subs.forEach(function(li){ if(!li.contains(e.target)){ li.classList.remove('open'); li.querySelector('button[aria-controls]').setAttribute('aria-expanded','false'); } });
  });

  /* КОНЕЦ: настольное меню. НАЧАЛО: плавающая кнопка связи. */
  /* ---- Floating contact button ---- */
  var fab=document.getElementById('fab'), fabMain=document.getElementById('fab-main'), fabList=document.getElementById('fab-list');
  function setFab(open){ fabList.hidden=!open; fab.classList.toggle('open',open); fabMain.setAttribute('aria-expanded',String(open)); fabMain.setAttribute('aria-label',open?'Закрыть':'Связаться с мастером'); }
  fabMain.addEventListener('click',function(){ setFab(fabList.hidden); });
  document.addEventListener('click',function(e){ if(!fab.contains(e.target) && !fabList.hidden) setFab(false); });

  /* Кнопка наверх: показываем после прокрутки; по явному нажатию плавно возвращаемся к началу страницы. */
  var backTop=document.getElementById("back-top");
  if(backTop){
    var desktopTop=matchMedia("(min-width:768px) and (hover:hover) and (pointer:fine)");
    function syncBackTop(){var visible=desktopTop.matches && window.scrollY>300;backTop.classList.toggle("is-visible",visible);backTop.tabIndex=visible?0:-1;}
    window.addEventListener("scroll",syncBackTop,{passive:true});
    desktopTop.addEventListener("change",syncBackTop);
    backTop.addEventListener("click",function(){window.scrollTo({top:0,behavior:matchMedia("(prefers-reduced-motion: reduce)").matches?"auto":"smooth"});});
    syncBackTop();
  }

  /* КОНЕЦ: кнопка связи. НАЧАЛО: управление модальными окнами. */
  /* ---- Modals ---- */
  var lastFocus=null, current=null;
  /* Открытие окна по id; service и title передаются из data-атрибутов кнопки. */
  function openModal(id,service,title){
    if(!panel.hidden){ panel.hidden=true; mOverlay.hidden=true; burger.setAttribute('aria-expanded','false'); }
    var target=document.getElementById(id); if(!target) return;
    lastFocus=document.activeElement; current=target;
    // hidden field tells which block the request came from
    var src=current.querySelector('input[name=service_source]');
    if(src){
      src.value=service||'Заказать звонок (шапка / меню)';
    }
    var form=current.querySelector('form'), done=current.querySelector('.done');
    var h=current.querySelector('#call-title'); if(h) h.textContent=title||'Заказать звонок';
    form.hidden=false; done.hidden=true;
    current.hidden=false; setFab(false); body.classList.add('locked');
    var opened=current;
    setTimeout(function(){ if(current!==opened || opened.hidden) return; var f=opened.querySelector('[data-autofocus]'); if(f) f.focus(); },30);
  }
  /* Закрытие окна и возврат фокуса на исходную кнопку. */
  function closeModal(){
    if(!current) return;
    current.hidden=true; current=null; body.classList.remove('locked');
    if(lastFocus && lastFocus.getClientRects().length) lastFocus.focus(); else if(burger.getClientRects().length) burger.focus(); else {var logo=document.querySelector('.header .logo');if(logo)logo.focus();}
  }
  document.querySelectorAll('[data-open]').forEach(function(b){ b.addEventListener('click',function(){ openModal(b.getAttribute('data-open'), b.getAttribute('data-service'), b.getAttribute('data-title')); }); });

  /* КОНЕЦ: управление окнами. НАЧАЛО: появление карточек при прокрутке. */
  /* ---- Services: slide-in on scroll ---- */
  var cards=document.querySelectorAll('.svc, .reveal');
  var reduce=window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  if('IntersectionObserver' in window && !reduce){
    cards.forEach(function(c){ if(c.getBoundingClientRect().top < window.innerHeight*0.9) c.classList.add('in'); });
    document.documentElement.classList.add('anim');
    var io=new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
    },{threshold:0.18, rootMargin:'0px 0px -40px 0px'});
    cards.forEach(function(c){ if(!c.classList.contains('in')) io.observe(c); });
  }
  /* КОНЕЦ: анимация прокрутки. НАЧАЛО: карусель портфолио. */
  /* ---- Before/after carousel ---- */
  (function(){
    var root=document.getElementById('ba'); if(!root) return;
    var track=root.querySelector('.ba-track'), cards=[].slice.call(root.querySelectorAll('.ba-card')), dots=[].slice.call(root.querySelectorAll('.ba-dot')), playBtn=root.querySelector('.ba-play');
    /* STEP — интервал автопрокрутки в миллисекундах (7000 = 7 секунд). */
    var cur=0, playing=!reduce, inView=false, hover=false, timer=null, STEP=7000;
    if(!playing){ root.classList.add('stopped'); playBtn.setAttribute('aria-pressed','true'); playBtn.querySelector('.pl-label').textContent='Листать'; }
    function slides(c){ return c.querySelectorAll('.ba-slide'); }
    function bar(c){ var b=c.querySelector('.ba-progress i'); b.style.animation='none'; void b.offsetWidth; b.style.animation=''; }
    /* Переключение фото внутри проекта. */
    function setSlide(c,i){
      var s=slides(c), n=s.length; i=(i+n)%n; c._i=i;
      s.forEach(function(el,k){ el.classList.toggle('is-on',k===i); });
      c.querySelectorAll('.ba-pips span').forEach(function(p,k){ p.classList.toggle('on',k===i); });
      bar(c);
    }
    /* Переключение между проектами. */
    function goCard(i){
      cur=(i+cards.length)%cards.length;
      track.style.transform='translateX(calc(-'+cur+' * (100% + 24px)))';
      cards.forEach(function(c,k){ var off=k!==cur; c.setAttribute('aria-hidden',String(off)); if('inert' in c) c.inert=off; });
      dots.forEach(function(d,k){ d.classList.toggle('on',k===cur); if(k===cur) d.setAttribute('aria-current','true'); else d.removeAttribute('aria-current'); });
      setSlide(cards[cur],0);
    }
    /* Условия паузы автопрокрутки. */
    function paused(){ return !playing||!inView||hover||document.hidden; }
    function sync(){ root.classList.toggle('paused',paused()); }
    function tick(){
      if(paused()) return;
      var c=cards[cur];
      if(c._i>=slides(c).length-1) goCard(cur+1); else setSlide(c,c._i+1);
    }
    function restart(){ clearInterval(timer); timer=setInterval(tick,STEP); bar(cards[cur]); }
    /* Кнопки, индикаторы и ручное управление каруселью. */
    cards.forEach(function(c){
      c._i=0;
      c.querySelector('.ba-nav.prev').addEventListener('click',function(){ setSlide(c,c._i-1); restart(); });
      c.querySelector('.ba-nav.next').addEventListener('click',function(){ setSlide(c,c._i+1); restart(); });
    });
    dots.forEach(function(d,k){ d.addEventListener('click',function(){ goCard(k); restart(); }); });
    root.querySelectorAll('.ba-arrow').forEach(function(a){ a.addEventListener('click',function(){ goCard(cur+Number(a.getAttribute('data-dir'))); restart(); }); });
    playBtn.addEventListener('click',function(){
      playing=!playing; playBtn.setAttribute('aria-pressed',String(!playing));
      playBtn.querySelector('.pl-label').textContent=playing?'Пауза':'Листать';
      root.classList.toggle('stopped',!playing); sync(); if(playing) restart();
    });
    root.addEventListener('mouseenter',function(){ hover=true; sync(); });
    root.addEventListener('mouseleave',function(){ hover=false; sync(); });
    document.addEventListener('visibilitychange',sync);
    /* Обработка свайпов на сенсорном экране. */
    // swipe
    var sx=null, sy=null;
    track.addEventListener('touchstart',function(e){ sx=e.touches[0].clientX; sy=e.touches[0].clientY; },{passive:true});
    track.addEventListener('touchend',function(e){
      if(sx===null) return;
      var dx=e.changedTouches[0].clientX-sx, dy=e.changedTouches[0].clientY-sy; sx=null;
      if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy)){ goCard(cur+(dx<0?1:-1)); restart(); }
    });
    if('IntersectionObserver' in window){
      new IntersectionObserver(function(es){ inView=es[0].isIntersecting; sync(); },{threshold:.3}).observe(root);
    } else { inView=true; }
    goCard(0); restart(); sync();
  })();

  /* КОНЕЦ: карусель. НАЧАЛО: раскрытие и скрытие прайса. */
  // Price table open / close
  var tOpen=document.getElementById('table-open'), tWrap=document.getElementById('ptable'), tClose=document.getElementById('table-close');
  // Прайс присутствует не на каждой странице: остальные обработчики должны работать независимо.
  if(tOpen && tWrap && tClose && tOpen.querySelector('.t-label')){
  var tLabel=tOpen.querySelector('.t-label');
  function setTable(open){
    tWrap.hidden=!open;
    tOpen.setAttribute('aria-expanded',String(open));
    tLabel.textContent=open?'Скрыть таблицу цен':'Таблица цен';
    if(!open) tOpen.scrollIntoView({block:'center'});
  }
  tOpen.addEventListener('click',function(){ setTable(tWrap.hidden); });
  tClose.addEventListener('click',function(){ setTable(false); tOpen.focus({preventScroll:true}); });
  // При переходе с другой страницы сразу раскрываем прайс.
  if(location.hash==='#table-open') setTable(true);
  window.addEventListener('hashchange',function(){if(location.hash==='#table-open') setTable(true);});
  }

  /* КОНЕЦ: прайс. НАЧАЛО: заглушки страниц услуг. Для настоящих ссылок уберите data-page в HTML. */
  // "Подробнее": service pages don't exist in the prototype yet
  var toast=document.getElementById('toast'), tTimer;
  document.querySelectorAll('[data-page]').forEach(function(a){
    a.addEventListener('click',function(e){
      e.preventDefault();
      toast.textContent='Здесь откроется страница услуги: '+a.getAttribute('href');
      toast.hidden=false; clearTimeout(tTimer); tTimer=setTimeout(function(){ toast.hidden=true; },2600);
    });
  });
  /* Переход к карточке по якорю: показать её даже при пропуске анимации. */
  // menu links to a service card: make sure it is shown even if the jump skips it
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    a.addEventListener('click',function(){ var t=document.getElementById(a.getAttribute('href').slice(1)); if(t && t.classList.contains('svc')) t.classList.add('in'); });
  });
  /* Единое меню услуг: раскрытие категорий, выбор и закрытие вне списка. */
  document.querySelectorAll('[data-service-picker]').forEach(function(picker){
    var trigger=picker.querySelector('.service-trigger'), menu=picker.querySelector('.service-menu'), value=picker.querySelector('input');
    function close(){menu.hidden=true;trigger.setAttribute('aria-expanded','false');}
    trigger.addEventListener('click',function(){if(!menu.hidden){close();return;}menu.hidden=false;trigger.setAttribute('aria-expanded','true');});
    picker.querySelectorAll('details').forEach(function(group){group.addEventListener('toggle',function(){if(group.open)picker.querySelectorAll('details').forEach(function(other){if(other!==group)other.open=false;});});});
    picker.querySelectorAll('[data-service-option]').forEach(function(option){option.addEventListener('click',function(){value.value=option.textContent.trim();trigger.firstElementChild.textContent=value.value;close();trigger.focus({preventScroll:true});});});
    document.addEventListener('click',function(e){if(!picker.contains(e.target))close();});
    picker.addEventListener('keydown',function(e){if(e.key==='Escape'&&!menu.hidden){e.stopPropagation();close();trigger.focus();}});
  });

  /* КОНЕЦ: навигация. НАЧАЛО: проверка форм и закрытие окон. Реальная отправка на сервер пока отсутствует. */
  document.querySelectorAll('.overlay').forEach(function(ov){
    ov.addEventListener('click',function(e){ if(e.target===ov) closeModal(); });
    ov.querySelectorAll('[data-close]').forEach(function(x){ x.addEventListener('click',closeModal); });
    var form=ov.querySelector('form'), err=ov.querySelector('.err'), done=ov.querySelector('.done');
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var ph=form.querySelector('[data-phone]');
      if(!isValidPhone(ph.value)){ ph.focus(); return; }
      if(!form.querySelector('[data-consent]').checked){ err.textContent='Отметьте согласие на обработку данных.'; err.hidden=false; return; }
      var picker=form.querySelector('[data-service-picker]');
      if(picker && !picker.querySelector('input').value){err.textContent='Выберите услугу или вариант «Другое / Нужна консультация».';err.hidden=false;picker.querySelector('.service-trigger').focus();return;}
      err.hidden=true; window.submitLead(form,err);
    });
  });
  /* Escape закрывает активное окно или меню. */
  document.addEventListener('keydown',function(e){
    if(e.key==='Tab' && current){
      var focusable=Array.from(current.querySelectorAll('button, a[href], input, select, textarea, [tabindex]')).filter(function(el){return !el.disabled && el.tabIndex>=0 && el.getClientRects().length;});
      if(!focusable.length){e.preventDefault();return;}
      var first=focusable[0], last=focusable[focusable.length-1], active=document.activeElement;
      if(!focusable.includes(active) || (e.shiftKey && active===first) || (!e.shiftKey && active===last)){e.preventDefault();(e.shiftKey?last:first).focus();}
      return;
    }
    if(e.key!=='Escape') return;
    if(current) closeModal();
    else if(!panel.hidden) setPanel(false);
    else if(!fabList.hidden) setFab(false);
    subs.forEach(function(li){ var wasOpen=li.classList.contains('open'); li.classList.remove('open'); var btn=li.querySelector('button[aria-controls]'); btn.setAttribute('aria-expanded','false'); if(wasOpen && li.contains(document.activeElement)) btn.focus(); });
  });

  /* КОНЕЦ: формы. НАЧАЛО: маска и проверка белорусского телефона. */
  /* ---- Phone mask +375 (XX) XXX-XX-XX ---- */
  /* Допустимые двухзначные коды номера. */
  var CODES=['25','29','33','44'];
  /* Удаление префикса и лишних символов. */
  function localDigits(v){
    if(/[^0-9\s()+-]/.test(v))return 'invalid';
    var d=v.replace(/\D/g,'');
    if(d.indexOf('375')===0) d=d.slice(3);
    else if(d.indexOf('80')===0) d=d.slice(2);
    return d;
  }
  /* Форматирование номера для отображения. */
  function fmt(l){
    var s='+375 (';
    if(!l.length) return s;
    s+=l.slice(0,2);
    if(l.length>=2) s+=') ';
    if(l.length>2) s+=l.slice(2,5);
    if(l.length>5) s+='-'+l.slice(5,7);
    if(l.length>7) s+='-'+l.slice(7,9);
    return s;
  }
  /* Проверка длины и кода номера. */
  window.isValidPhone=function(v){ var l=localDigits(v); return /^(25|29|33|44)[0-9]{7}$/.test(l); };
  document.querySelectorAll('[data-phone]').forEach(function(inp){
    var prev=inp.value;
    var notice=document.createElement('div');
    notice.className='phone-error';
    notice.id=inp.id+'-error';
    notice.setAttribute('role','alert');
    notice.textContent='Введите корректный номер телефона для связи';
    notice.hidden=true;
    inp.after(notice);
    inp.setAttribute('aria-describedby', [inp.getAttribute('aria-describedby'),notice.id].filter(Boolean).join(' '));
    function showError(show){
      notice.hidden=!show;
      inp.setAttribute('aria-invalid',String(show));
    }
    function checkPhone(force){
      var l=localDigits(inp.value);
      var bad=l==='invalid'||(l.length>=2&&CODES.indexOf(l.slice(0,2))===-1)||l.length>9;
      showError(!window.isValidPhone(inp.value)&&(bad||force));
    }
    inp.addEventListener('focus',function(){ if(!inp.value) inp.value='+375 ('; prev=inp.value; });
    inp.addEventListener('blur',function(){
      if(localDigits(inp.value).length===0) inp.value='';
      checkPhone(Boolean(inp.value));
      prev=inp.value;
    });
    inp.addEventListener('input',function(e){
      var l=localDigits(inp.value);
      if(e.inputType==='deleteContentBackward' && l===localDigits(prev)) l=l.slice(0,-1);
      inp.value=l.length>9||l==='invalid'?inp.value:fmt(l); prev=inp.value;
      checkPhone(false);
    });
    inp.addEventListener('invalid',function(e){ e.preventDefault(); checkPhone(true); inp.focus(); });
    if(inp.form) inp.form.addEventListener('submit',function(e){
      if(inp.disabled) return;
      checkPhone(true);
      if(!window.isValidPhone(inp.value)){
        e.preventDefault(); e.stopImmediatePropagation(); inp.focus();
      }
    },true);
    if(inp.form) inp.form.addEventListener('reset',function(){ showError(false); prev=''; });
  });

  /* КОНЕЦ: телефон. НАЧАЛО: предпросмотр фотографий в обеих формах. */
  /* ---- Photo previews (both forms) ---- */
  document.querySelectorAll('.upload input[type=file]').forEach(function(input){
    var field=input.closest('.field'), thumbs=field.querySelector('.thumbs'), upText=field.querySelector('.upload-text');
    input.addEventListener('change',function(){
      thumbs.innerHTML='';
      /* Показываются первые пять выбранных файлов; это не серверное ограничение загрузки. */
      var files=Array.prototype.slice.call(input.files||[]);
      upText.textContent=files.length?('Выбрано фото: '+files.length):'Прикрепить фото';
      files.forEach(function(f){
        var r=new FileReader();
        r.onload=function(){ var img=document.createElement('img'); img.src=r.result; img.alt='Прикреплённое фото'; thumbs.appendChild(img); };
        r.readAsDataURL(f);
      });
    });
  });
window.submitLead=async function(form,err){
    if(form.dataset.sending==='1')return;
    form.dataset.sending='1';
    var data=new FormData(form);
    data.set('return_scroll',String(Math.round(window.scrollY)));
    var button=form.querySelector('button[type=submit]');
    if(button)button.disabled=true;
    try{
      var response=await fetch(form.action,{method:'POST',body:data,credentials:'same-origin'});
      var result=await response.json();
      if(!response.ok||!result.ok||result.redirect!=='/spasibo/')throw new Error(result.message||'Не удалось отправить заявку.');
      document.querySelectorAll('form').forEach(function(f){f.reset();f.querySelectorAll('.thumbs').forEach(function(t){t.replaceChildren();});f.querySelectorAll('.upload-text').forEach(function(t){t.textContent='Прикрепить фото';});f.querySelectorAll('.service-trigger').forEach(function(t){t.firstElementChild.textContent='Выберите услугу';});});
      location.assign(result.redirect);
    }catch(e){err.textContent=e.message||'Ошибка отправки. Попробуйте позже.';err.hidden=false;}
    finally{delete form.dataset.sending;if(button)button.disabled=false;}
  };
  window.addEventListener('pageshow',function(){
    var match=location.hash.match(/^#return-scroll-([0-9]+)$/);
    if(match){history.replaceState(null,'',location.pathname+location.search);requestAnimationFrame(function(){window.scrollTo(0,Number(match[1]));});}
  });
/* КОНЕЦ: предпросмотр фотографий и основной скрипт. */
})();
