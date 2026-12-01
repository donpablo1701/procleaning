/* Сворачиваем полную таблицу и возвращаем фокус к её заголовку. */
(function(){
  const details=document.getElementById('full-price-disclosure');
  const close=document.getElementById('full-price-close');
  if(!details||!close)return;
  close.addEventListener('click',function(){
    details.open=false;
    details.querySelector('summary').focus({preventScroll:true});
    document.getElementById('full-price-table').scrollIntoView({block:'start',behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});
  });
})();
