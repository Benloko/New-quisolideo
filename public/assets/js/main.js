// Small script to add `scrolled` class to navbar on page scroll
(function(){
  function onScroll(){
    var nav = document.querySelector('.navbar');
    if(!nav) return;
    if(window.scrollY > 40) nav.classList.add('scrolled'); else nav.classList.remove('scrolled');
  }
  document.addEventListener('DOMContentLoaded', function(){
    onScroll();
    window.addEventListener('scroll', onScroll, {passive:true});
  });
})();
