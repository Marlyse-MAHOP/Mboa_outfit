// Base de produits (exemples). Remplace images par des chemins réels dans /images
const produits = [
  {id:1, nom:'Sanja Bamiléké', desc:'Tissu Bamiléké traditionnel, 100% coton.', prix:45000, stock:5, categorie:'Sanja', region:'Ouest', taille:['M','L'], image:'images/sanja1.jpg'},
  {id:2, nom:'Gandoura Douala', desc:'Gandoura légère pour cérémonie.', prix:38000, stock:6, categorie:'Gandoura', region:'Littoral', taille:['S','M','L'], image:'images/gandoura1.jpg'},
  {id:3, nom:'Kaba Yaoundé', desc:'Kaba élégante pour femme.', prix:52000, stock:3, categorie:'Kaba', region:'Centre', taille:['S','M','L'], image:'images/kaba1.jpg'},
  {id:4, nom:'Accessoire Perles', desc:'Collier artisanal en perles.', prix:8000, stock:15, categorie:'Accessoire', region:'Nord', taille:[], image:'images/collier1.jpg'},
  {id:5, nom:'Tissu Wax spécial', desc:'Tissu wax coloré haute qualité.', prix:25000, stock:12, categorie:'Tissu', region:'Sud', taille:[], image:'images/tissu1.jpg'},
  {id:6, nom:'Sanja Urbain', desc:'Sanja moderne avec motif.', prix:47000, stock:4, categorie:'Sanja', region:'Ouest', taille:['M','L'], image:'images/sanja2.jpg'}
];

// Rendre disponible globalement
if(typeof window !== 'undefined') window.produits = produits;

// Renders
function renderFeatured(){
  const container = document.getElementById('featured-grid');
  if(!container) return;
  const featured = produits.slice(0,4);
  container.innerHTML = '';
  featured.forEach(p=>{
    const card = document.createElement('div'); card.className='card';
    card.innerHTML = `
      <img src="${p.image}" alt="${p.nom}" />
      <h4>${p.nom}</h4>
      <p>${p.desc}</p>
      <div class="price">${p.prix} XAF</div>
      <div class="actions">
        <button class="btn btn-outline" onclick="location.href='catalogue.html'">Voir</button>
        <button class="btn btn-primary" onclick="addToCart(${p.id},1)">Ajouter</button>
      </div>
    `;
    container.appendChild(card);
  });
}

function renderCatalogue(){
  const grid = document.getElementById('productsGrid');
  const catSelect = document.getElementById('categoryFilter');
  const regionSelect = document.getElementById('regionFilter');
  const search = document.getElementById('search');
  if(!grid) return;

  // populate filters
  const cats = ['all', ...new Set(produits.map(p=>p.categorie))];
  const regs = ['all', ...new Set(produits.map(p=>p.region))];
  catSelect.innerHTML = cats.map(c=>`<option value="${c}">${c}</option>`).join('');
  regionSelect.innerHTML = regs.map(r=>`<option value="${r}">${r}</option>`).join('');

  function filterAndRender(){
    const q = (search.value||'').toLowerCase();
    const cat = catSelect.value;
    const reg = regionSelect.value;
    const list = produits.filter(p=>{
      if(cat!=='all' && p.categorie!==cat) return false;
      if(reg!=='all' && p.region!==reg) return false;
      if(q && !(p.nom.toLowerCase().includes(q) || p.desc.toLowerCase().includes(q))) return false;
      return true;
    });
    grid.innerHTML = '';
    list.forEach(p=>{
      const card = document.createElement('div'); card.className='card';
      card.innerHTML = `
        <img src="${p.image}" alt="${p.nom}" />
        <h4>${p.nom}</h4>
        <p>${p.desc}</p>
        <div class="price">${p.prix} XAF</div>
        <div class="actions">
          <button class="btn btn-outline" onclick="openProduct(${p.id})">Détails</button>
          <button class="btn btn-primary" onclick="addToCart(${p.id},1)">Ajouter</button>
        </div>
      `;
      grid.appendChild(card);
    });
  }

  catSelect.addEventListener('change', filterAndRender);
  regionSelect.addEventListener('change', filterAndRender);
  search.addEventListener('input', filterAndRender);
  document.getElementById('clearFilters').addEventListener('click', ()=>{ search.value=''; catSelect.value='all'; regionSelect.value='all'; filterAndRender(); });

  filterAndRender();
}

function openProduct(id){
  // v1: redirige vers catalogue (amélioration: page produit dédiée)
  location.href = 'catalogue.html';
}
