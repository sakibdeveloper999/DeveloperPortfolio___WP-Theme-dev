(function(){
  // Small interactive helpers
  document.addEventListener('DOMContentLoaded', function(){
    // Example: make external links open in new tab
    Array.from(document.querySelectorAll('a[href^="http"]')).forEach(function(a){
      if(a.hostname !== location.hostname) a.setAttribute('target','_blank');
    });
  });
})();