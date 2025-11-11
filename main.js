// petits helpers UI
document.addEventListener('DOMContentLoaded', ()=>{
  // year
  document.querySelectorAll('#year, #year2, #year3, #year4').forEach(el=>el.textContent = new Date().getFullYear());

  // nav toggle
  document.querySelectorAll('.nav-toggle').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const nav = document.querySelector('.nav');
      if(!nav) return;
      nav.classList.toggle('open');
    });
  });

  // update cart count (on all pages)
  if(typeof updateCartCount === 'function') updateCartCount();

  // render featured on home
  if(document.getElementById('featured-grid') && typeof renderFeatured === 'function'){
    renderFeatured();
  }
});
// Script pour ouvrir/fermer le menu mobile
const navToggle = document.getElementById("navToggle");
const nav = document.querySelector(".nav");

navToggle.addEventListener("click", () => {
  nav.classList.toggle("open");
});
