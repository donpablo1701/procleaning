/* Общий модуль цен: работает на любой странице после подключения data/prices.js.
 * data-price — ключ тарифа; data-unit — единица; data-price-prefix="none" убирает «от».
 * Не меняйте цены здесь: редактируйте только data/prices.js.
 */
(function(){
  "use strict";
  const prices=window.ProCleaningPrices;
  if(!prices)return;
  function render(){
    document.querySelectorAll("[data-price]").forEach(function(el){
      const key=el.dataset.price;
      if(!Object.prototype.hasOwnProperty.call(prices,key))return;
      const value=prices[key];
      el.textContent=value===null?"По договорённости":(el.dataset.pricePrefix==="none"?"":"от ")+value.toLocaleString("ru-RU")+" "+(el.dataset.unit||"руб.");
    });
  }
  if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",render);
  else render();
})();
