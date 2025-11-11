session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produit_id'])) {
    $id = (int)$_POST['produit_id'];
    $qty = 1; // toujours 1 par clic

    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] += $qty;
    } else {
        $_SESSION['panier'][$id] = $qty;
    }

    header('Location: catalogue.php'); // retour au catalogue
    exit;
}

// Gestion simple du panier via localStorage
const CART_KEY = 'mboa_cart_v1';

function getCart(){
  return JSON.parse(localStorage.getItem(CART_KEY) || '[]');
}

function saveCart(cart){
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCartCount();
}

function addToCart(productId, qty=1){
  const prod = produits.find(p=>p.id===productId);
  if(!prod) return;
  const cart = getCart();
  const exist = cart.find(i=>i.id===productId);
  if(exist){
    exist.qty += qty;
  } else {
    cart.push({id:prod.id, nom:prod.nom, prix:prod.prix, image:prod.image, qty:qty});
  }
  saveCart(cart);
  renderToast('Produit ajouté au panier');
}

function removeFromCart(productId){
  let cart = getCart();
  cart = cart.filter(i=>i.id!==productId);
  saveCart(cart);
}

function updateQty(productId, qty){
  const cart = getCart();
  const item = cart.find(i=>i.id===productId);
  if(!item) return;
  item.qty = qty;
  if(item.qty<=0) removeFromCart(productId);
  else saveCart(cart);
}

function clearCart(){ localStorage.removeItem(CART_KEY); updateCartCount(); }

function cartSubtotal(){
  const cart = getCart();
  return cart.reduce((s,i)=>s + i.prix * i.qty, 0);
}

function updateCartCount(){
  const count = getCart().reduce((s,i)=>s+i.qty,0);
  document.querySelectorAll('#cart-count').forEach(el=>el.textContent = count);
}

// Render functions used on pages
function renderFeatured(){ /* defined in produits.js - kept for compatibility */ }
function renderCatalogue(){ /* defined in produits.js - kept for compatibility */ }

function renderToast(msg, time=1200){
  const t = document.createElement('div'); t.className='notice'; t.style.position='fixed'; t.style.right='1rem'; t.style.bottom='1rem'; t.textContent=msg; document.body.appendChild(t);
  setTimeout(()=>t.remove(), time);
}

function renderCartPage(){
  const container = document.getElementById('cartItems');
  if(!container) return;
  const cart = getCart();
  container.innerHTML = '';
  if(cart.length===0){
    container.innerHTML = '<p>Votre panier est vide.</p>';
    document.getElementById('subtotal').textContent = '0';
    document.getElementById('shipping').textContent='0';
    document.getElementById('total').textContent='0';
    return;
  }
  cart.forEach(item=>{
    const el = document.createElement('div'); el.className='cart-item';
    el.innerHTML = `
      <img src="${item.image}" alt="${item.nom}" />
      <div style="flex:1">
        <h4>${item.nom}</h4>
        <p>${item.prix} XAF</p>
        <div>
          <label>Qté: <input class="qty" type="number" min="1" value="${item.qty}" onchange="updateQty(${item.id}, parseInt(this.value) || 1)" /></label>
          <button class="btn btn-outline" onclick="removeFromCart(${item.id}); renderCartPage();">Supprimer</button>
        </div>
      </div>
    `;
    container.appendChild(el);
  });
  const subtotal = cartSubtotal();
  const shipping = subtotal > 0 ? 2000 : 0;
  const total = subtotal + shipping;
  document.getElementById('subtotal').textContent = subtotal;
  document.getElementById('shipping').textContent = shipping;
  document.getElementById('total').textContent = total;
}

// Checkout simulation
if(typeof window !== 'undefined'){
  window.addEventListener('DOMContentLoaded', ()=>{
    updateCartCount();
    if(typeof renderFeatured === 'function') renderFeatured();
    // if on cart page
    if(document.getElementById('cartItems')){
      renderCartPage();
      const checkoutBtn = document.getElementById('checkoutBtn');
      if(checkoutBtn){
        checkoutBtn.addEventListener('click', ()=>{
          clearCart();
          renderCartPage();
          document.getElementById('checkoutResult').textContent = 'Commande passée — merci ! (Simulé)';
        });
      }
    }
  });

  // expose some methods for inline onclick
  window.addToCart = function(id, qty){ addToCart(id,qty); };
  window.removeFromCart = removeFromCart;
  window.updateQty = function(id, qty){ updateQty(id, qty); renderCartPage(); };
}
