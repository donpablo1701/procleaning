/* Калькулятор: единый справочник тарифов, расчёт и поля будущего обработчика. */
(function(){
'use strict';
const form=document.getElementById('cleaning-calculator');
if(!form)return;
const prices=window.ProCleaningPrices;
const $=id=>document.getElementById(id);
const money=n=>new Intl.NumberFormat('ru-BY',{maximumFractionDigits:2}).format(n)+' руб.';
const round=n=>Math.round((n+Number.EPSILON)*100)/100;
const selected=id=>$(id).value;
const label=id=>$(id).selectedOptions[0].textContent;
const fields=[...form.querySelectorAll('[data-key]')];
const known=k=>prices&&Object.prototype.hasOwnProperty.call(prices,k)&&(prices[k]===null||Number.isFinite(prices[k])&&prices[k]>=0);
const requiredKeys=[...fields.map(f=>f.dataset.key),'window_min','kitchen_regular','kitchen_general','kitchen_full','bath_regular','bath_general','office_once','office_regular','office_general','office_repair',...['general','regular','repair','move'].flatMap(t=>['1','2','3','m2'].map(s=>t+'_'+s))];
if(!requiredKeys.every(known)){ $('calc-lines').textContent='Тарифы временно недоступны. Уточните стоимость по телефону.';return; }
for(const el of form.querySelectorAll('[data-rate]')){const k=el.dataset.rate;const field=fields.find(f=>f.dataset.key===k);el.textContent=prices[k]===null?'По договорённости':money(prices[k])+' / '+field.dataset.unit;}
$('calc-window-min').textContent=money(prices.window_min);
// Визуальный аккордеон поверх исходного select: имена и значения формы сохраняются.
const pickers=['clean_type','kitchen_type','bath_type','office_type'].map(id=>{
  const select=$(id), title=form.querySelector('label[for="'+id+'"]');
  const details=document.createElement('details');details.className='calc-picker';
  const summary=document.createElement('summary');
  const heading=document.createElement('span');heading.className='calc-picker-title';heading.textContent=title.textContent;
  const current=document.createElement('span');current.className='calc-picker-current';
  const mark=document.createElement('span');mark.className='calc-picker-mark';mark.setAttribute('aria-hidden','true');
  summary.append(heading,current,mark);
  const choices=document.createElement('div');choices.className='calc-picker-options';
  const buttons=Array.from(select.options,option=>{
    const button=document.createElement('button');button.type='button';button.textContent=option.textContent;
    button.addEventListener('click',()=>{
      if(select.disabled)return;
      select.value=option.value;details.open=false;
      select.dispatchEvent(new Event('change',{bubbles:true}));summary.focus();
    });
    choices.append(button);return button;
  });
  details.append(summary,choices);select.after(details);select.hidden=true;title.hidden=true;
  summary.addEventListener('click',e=>{if(select.disabled)e.preventDefault();});
  details.addEventListener('keydown',e=>{if(e.key==='Escape'&&details.open){e.preventDefault();details.open=false;summary.focus();}});
  return {select,details,summary,current,buttons};
});
function syncPickers(){
  for(const p of pickers){
    p.current.textContent=p.select.selectedOptions[0].textContent;
    p.summary.setAttribute('aria-disabled',String(p.select.disabled));
    p.summary.tabIndex=p.select.disabled?-1:0;
    p.details.classList.toggle('is-disabled',p.select.disabled);
    if(p.select.disabled)p.details.open=false;
    p.buttons.forEach((b,i)=>{b.disabled=p.select.disabled;b.setAttribute('aria-pressed',String(i===p.select.selectedIndex));});
  }
}
let orderValid=false;
function calculate(){
const items=[], pending=[], errors=[];
function add(key,name,quantity,unit){
if(!known(key)){errors.push('Тариф недоступен: '+name);return;}
if(prices[key]===null){pending.push({key,name,quantity,unit,rate:null,subtotal:null});return;}
items.push({key,name,quantity,unit,rate:prices[key],subtotal:round(quantity*prices[key])});
}
function quantity(el,required=false){
if(el.value===''&&!required&&!el.validity.badInput)return 0;
const n=el.valueAsNumber;
if(!Number.isFinite(n)||!el.validity.valid||n<0||(required&&n<=0)){errors.push('Укажите корректное значение: '+(el.dataset.label||el.name));return 0;}
return n;
}
const clean=selected('clean_type'), room=form.querySelector('[name="room_type"]:checked').value;
const areaField=$('home_area');
areaField.disabled=!(clean&&room==='m2');$('calc-home-area').hidden=areaField.disabled;
for(const id of ['kitchen_type','bath_type']){if(clean)$(id).value='';$(id).disabled=!!clean;}
$('calc-room-note').hidden=!clean;
$('calc-home-price').textContent='';
if(clean){
const key=clean+'_'+room;
const n=room==='m2'?quantity(areaField,true):1;
const name=({general:'Генеральная уборка (обычные окна включены)',regular:'Поддерживающая уборка',repair:'Уборка после ремонта',move:'Уборка после переезда и квартирантов'}[clean])+' — '+form.querySelector('[name="room_type"]:checked').parentElement.textContent.trim().replace(/\s+/g,' ');
if(n>0){add(key,name,n,room==='m2'?'м²':'объект');$('calc-home-price').textContent=prices[key]===null?'По договорённости':money(round(n*prices[key]));}
}
for(const [id,prefix] of [['kitchen_type','Кухня'],['bath_type','Санузел']])if(selected(id)&&!$(id).disabled)add(selected(id),prefix+' — '+label(id),1,'объект');
const includedWindows=clean==='general';
$('calc-windows-included').hidden=!includedWindows;
for(const f of fields){const included=includedWindows&&/^window_[123]$/.test(f.dataset.key);if(included)f.value='0';f.disabled=included;if(included)continue;const n=quantity(f);if(n>0)add(f.dataset.key,f.dataset.label,n,f.dataset.unit);}
const office=selected('office_type');$('office_area').disabled=!office;
if(office){const n=quantity($('office_area'),true);if(n>0)add(office,'Офис / магазин — '+label('office_type'),n,'м²');}
const windows=items.filter(x=>x.key.startsWith('window_'));
const windowSum=round(windows.reduce((s,x)=>s+x.subtotal,0));
if(windows.length&&items.length===windows.length&&!pending.length&&windowSum<prices.window_min){items.push({key:'window_min',name:'Доплата до минимального заказа мойки окон',quantity:1,unit:'заказ',rate:round(prices.window_min-windowSum),subtotal:round(prices.window_min-windowSum)});}
const total=round(items.reduce((s,x)=>s+x.subtotal,0));
const hasItems=items.length>0||pending.length>0;
orderValid=!errors.length&&hasItems;
$('calc-callback-open').disabled=!orderValid;
syncPickers();
const lines=$('calc-lines');lines.replaceChildren();
// Удаляем исходный выбор, а не только строку итоговой карточки.
function removeItem(key){
  const field=fields.find(f=>f.dataset.key===key);
  if(field)field.value='0';
  else if(/^(general|regular|repair|move)_/.test(key)){$('clean_type').value='';$('home_area').value='';}
  else if(key.startsWith('office_')){$('office_type').value='';$('office_area').value='';}
  else if(key.startsWith('kitchen_'))$('kitchen_type').value='';
  else if(key.startsWith('bath_'))$('bath_type').value='';
  else return;
  calculate();
}
function line(name,value,key){
  const row=document.createElement('div');row.className='calc-line';
  const a=document.createElement('span'),b=document.createElement('strong');a.textContent=name;b.textContent=value;
  row.append(a,b);
  // Минимальная стоимость окон — производная расчёта, а не отдельная услуга.
  if(key&&key!=='window_min'){
    const button=document.createElement('button');button.type='button';button.className='calc-remove';button.textContent='×';
    button.setAttribute('aria-label','Удалить: '+name);button.title='Удалить услугу';
    button.addEventListener('click',()=>{
      const index=Array.from(lines.querySelectorAll('.calc-remove')).indexOf(button);
      removeItem(key);
      const remaining=lines.querySelectorAll('.calc-remove');
      if(remaining.length)remaining[Math.min(index,remaining.length-1)].focus();
      else if(!$('calc-callback').hidden)$('calc-callback-back').focus();
      else $('calc-reset').focus();
    });
    row.append(button);
  }
  lines.append(row);
}
for(const x of items)line(x.name+' · '+x.quantity+' '+x.unit,money(x.subtotal),x.key);
for(const x of pending)line(x.name+' · '+x.quantity+' '+x.unit,'Индивидуально',x.key);
for(const e of errors)line(e,'Уточните');
if(!hasItems&&!errors.length)lines.textContent='Выберите услуги для расчёта.';
$('calc-total').textContent=errors.length?'Уточните параметры':items.length?'от '+money(total)+(pending.length?' + индивидуальная оценка':''):pending.length?'По договорённости':'—';
$('estimated-total').value=!errors.length&&items.length?String(total):'';
$('calculation-json').value=JSON.stringify({version:1,currency:'BYN',source:'calculator',items,pending,estimated_total:!errors.length&&items.length?total:null,valid:!errors.length&&hasItems,parameters:{ordinary_windows_included:includedWindows,clean_type:clean||null,room_type:clean?room:null,home_area:clean&&room==='m2'?areaField.valueAsNumber:null,office_type:office||null,office_area:office?$('office_area').valueAsNumber:null}});
}
form.addEventListener('input',calculate);form.addEventListener('change',calculate);
// Контактный этап остаётся частью той же формы и того же расчёта.
function callbackStage(open){
  $('calc-callback').hidden=!open;
  $('calc-order-actions').hidden=open;
  $('calc-callback-open').setAttribute('aria-expanded',String(open));
  for(const id of ['calc-name','calc-phone','calc-consent'])$(id).disabled=!open;
  if(open)$('calc-name').focus();else $('calc-callback-open').focus();
}
$('calc-callback-open').addEventListener('click',()=>{calculate();if(orderValid)callbackStage(true);});
$('calc-callback-back').addEventListener('click',()=>callbackStage(false));
// До подключения серверного обработчика не отправляем данные и не имитируем успех.
form.addEventListener('submit',e=>{
e.preventDefault();calculate();
let err=$('calc-send-error');
if(!err){err=document.createElement('p');err.id='calc-send-error';err.setAttribute('role','alert');$('calc-callback-submit').before(err);}
err.hidden=true;
if(!orderValid||!window.isValidPhone($('calc-phone').value)||!$('calc-consent').checked){err.textContent='Проверьте расчёт, мобильный номер и согласие.';err.hidden=false;return;}
window.submitLead(form,err);
});
$('calc-reset').addEventListener('click',()=>{for(const el of form.querySelectorAll('.calc-options input,.calc-options select')){if(el.type==='radio')el.checked=el.defaultChecked;else if(el.type==='checkbox')el.checked=false;else if(el.tagName==='SELECT')el.selectedIndex=0;else el.value=el.defaultValue;}calculate();});
calculate();
})();
