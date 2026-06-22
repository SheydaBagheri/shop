<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$name = $_SESSION['first_name'] ?? 'کاربر';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>فروشگاه | All Beauty</title>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Vazirmatn', sans-serif;
    background: linear-gradient(160deg, #f5e6ef 0%, #e8c8d8 40%, #d9aec8 100%);
    min-height: 100vh;
    direction: rtl;
  }

  /* ─── NAV ─── */
  nav {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(255,255,255,0.5);
    padding: 0.85rem 2.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .nav-logo {
    font-size: 1.45rem;
    font-weight: 800;
    color: #5b1a6e;
    letter-spacing: -0.5px;
  }
  .nav-logo span { color: #c2185b; }

  .nav-left {
    display: flex;
    align-items: center;
    gap: 0.8rem;
  }
  .nav-greeting { font-size: 0.9rem; color: #7b5080; }

  .cart-btn {
    background: #5b1a6e;
    color: white;
    border: none;
    padding: 0.5rem 1.1rem;
    border-radius: 50px;
    cursor: pointer;
    font-family: 'Vazirmatn', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: background 0.2s, transform 0.2s;
  }
  .cart-btn:hover { background: #3d1050; transform: scale(1.04); }

  .cart-badge {
    background: #e91e8c;
    color: white;
    border-radius: 50px;
    padding: 1px 7px;
    font-size: 0.78rem;
    font-weight: 700;
    min-width: 20px;
    text-align: center;
  }

  .logout-link {
    font-size: 0.85rem;
    color: #a08090;
    text-decoration: none;
    transition: color 0.2s;
  }
  .logout-link:hover { color: #5b1a6e; }

  /* ─── HERO ─── */
  .hero {
    text-align: center;
    padding: 3rem 1rem 1.5rem;
  }
  .hero h1 {
    font-size: 2.1rem;
    font-weight: 800;
    color: #3d1050;
    margin-bottom: 0.5rem;
  }
  .hero p {
    font-size: 0.95rem;
    color: #7b5080;
    font-weight: 400;
  }

  /* ─── FILTER ─── */
  .filters {
    display: flex;
    justify-content: center;
    gap: 0.6rem;
    padding: 1.2rem 1rem 1.8rem;
    flex-wrap: wrap;
  }
  .f-btn {
    padding: 0.45rem 1.3rem;
    border-radius: 50px;
    border: 1.5px solid #5b1a6e;
    background: transparent;
    color: #5b1a6e;
    font-family: 'Vazirmatn', sans-serif;
    font-size: 0.88rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.22s;
  }
  .f-btn:hover { background: rgba(91,26,110,0.08); }
  .f-btn.active {
    background: #5b1a6e;
    color: white;
    border-color: #5b1a6e;
  }

  /* ─── GRID ─── */
  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 1.4rem;
    padding: 0 2.5rem 4rem;
    max-width: 1300px;
    margin: 0 auto;
  }

  .card {
    background: rgba(255,255,255,0.92);
    border-radius: 20px;
    padding: 1.6rem 1.2rem 1.2rem;
    text-align: center;
    box-shadow: 0 2px 12px rgba(91,26,110,0.07);
    transition: transform 0.28s cubic-bezier(0.4,0,0.2,1), box-shadow 0.28s;
    animation: fadeUp 0.45s ease both;
  }
  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 32px rgba(91,26,110,0.14);
  }

  .card-emoji {
    font-size: 3rem;
    display: block;
    margin-bottom: 0.9rem;
    line-height: 1;
  }
  .card-name {
    font-size: 1rem;
    font-weight: 600;
    color: #3d1050;
    margin-bottom: 0.35rem;
  }
  .card-price {
    font-size: 0.95rem;
    font-weight: 700;
    color: #5b1a6e;
    margin-bottom: 1.1rem;
  }

  .add-btn {
    width: 100%;
    background: #5b1a6e;
    color: white;
    border: none;
    padding: 0.6rem 0;
    border-radius: 50px;
    font-family: 'Vazirmatn', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
  }
  .add-btn:hover { background: #3d1050; }
  .add-btn:active { transform: scale(0.97); }

  /* ─── CART PANEL ─── */
  .overlay {
    position: fixed; inset: 0;
    background: rgba(60,20,80,0.35);
    z-index: 200;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s;
  }
  .overlay.open { opacity: 1; visibility: visible; }

  .cart-panel {
    position: fixed;
    left: 0; top: 0; bottom: 0;
    width: 350px;
    max-width: 92vw;
    background: white;
    z-index: 201;
    padding: 1.8rem 1.5rem;
    transform: translateX(-100%);
    transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
    display: flex;
    flex-direction: column;
    gap: 0.8rem;
    overflow-y: auto;
  }
  .cart-panel.open { transform: translateX(0); }

  .cart-panel h2 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #3d1050;
    padding-bottom: 0.8rem;
    border-bottom: 1.5px solid #f3e5f5;
  }
  .cart-empty { text-align: center; color: #bbb; padding: 2.5rem 0; font-size: 0.95rem; }

  .c-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.6rem 0;
    border-bottom: 1px solid #fce4ec;
  }
  .c-item-info { display: flex; flex-direction: column; gap: 2px; }
  .c-item-name { font-size: 0.92rem; color: #3d1050; font-weight: 500; }
  .c-item-price { font-size: 0.85rem; color: #5b1a6e; font-weight: 600; }
  .rm-btn { background: none; border: none; color: #e57373; cursor: pointer; font-size: 1rem; padding: 4px; }

  .cart-total {
    font-weight: 700;
    color: #3d1050;
    font-size: 1rem;
    text-align: center;
    padding: 0.4rem 0;
    border-top: 1.5px solid #f3e5f5;
    margin-top: auto;
  }

  .checkout-btn {
    background: #5b1a6e;
    color: white;
    border: none;
    padding: 0.85rem;
    border-radius: 50px;
    font-family: 'Vazirmatn', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
  }
  .checkout-btn:hover { background: #3d1050; }

  /* ─── TOAST ─── */
  .toast {
    position: fixed;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%) translateY(80px);
    background: #3d1050;
    color: white;
    padding: 0.7rem 1.6rem;
    border-radius: 50px;
    font-size: 0.88rem;
    font-weight: 500;
    z-index: 400;
    transition: transform 0.38s cubic-bezier(0.4,0,0.2,1);
    white-space: nowrap;
  }
  .toast.show { transform: translateX(-50%) translateY(0); }

  /* ─── ANIMATION ─── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ─── RESPONSIVE ─── */
  @media (max-width: 640px) {
    nav { padding: 0.8rem 1rem; }
    .grid { padding: 0 1rem 3rem; gap: 1rem; }
    .hero h1 { font-size: 1.5rem; }}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-logo">All Beauty <span>✦</span></div>
  <div class="nav-left">
    <span class="nav-greeting">سلام، <?= htmlspecialchars($name) ?></span>
    <button class="cart-btn" onclick="toggleCart()">🛒 سبد خرید
      <span class="cart-badge" id="cartCount">0</span>
    </button>
    <a href="logout.php" class="logout-link">خروج</a>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
  <h1>💄 فروشگاه محصولات زیبایی</h1>
  <p>بهترین محصولات را انتخاب کنید</p>
</div>

<!-- FILTERS -->
<div class="filters">
  <button class="f-btn active" onclick="filter(this,'all')">همه</button>
  <button class="f-btn" onclick="filter(this,'skin')">مراقبت پوست</button>
  <button class="f-btn" onclick="filter(this,'makeup')">آرایشی</button>
  <button class="f-btn" onclick="filter(this,'hair')">مراقبت مو</button>
  <button class="f-btn" onclick="filter(this,'perfume')">عطر</button>
</div>

<!-- PRODUCTS -->
<div class="grid" id="grid"></div>

<!-- CART OVERLAY + PANEL -->
<div class="overlay" id="overlay" onclick="toggleCart()"></div>
<div class="cart-panel" id="cartPanel">
  <h2>🛒 سبد خرید</h2>
  <div id="cartItems"><p class="cart-empty">سبد خرید خالی است</p></div>
  <div class="cart-total" id="cartTotal" style="display:none"></div>
  <button class="checkout-btn" id="checkoutBtn" style="display:none" onclick="checkout()">ثبت سفارش ✓</button>
</div>

<div class="toast" id="toast"></div>

<script>
const products = [
  {id:1, name:'کرم مرطوب‌کننده رز',   price:185000, emoji:'🌹', cat:'skin'},
  {id:2, name:'سرم ویتامین C',          price:320000, emoji:'✨', cat:'skin'},
  {id:3, name:'ماسک صورت طلایی',       price:95000,  emoji:'🍯', cat:'skin'},
  {id:4, name:'رژ لب مخملی',           price:75000,  emoji:'💄', cat:'makeup'},
  {id:5, name:'پودر فیکساتور',         price:140000, emoji:'🌸', cat:'makeup'},
  {id:6, name:'ریمل حجم‌دهنده',        price:110000, emoji:'👁️', cat:'makeup'},
  {id:7, name:'شامپو کراتینه',         price:165000, emoji:'💆', cat:'hair'},
  {id:8, name:'ماسک موی آووکادو',      price:120000, emoji:'🥑', cat:'hair'},
  {id:9, name:'روغن آرگان',            price:280000, emoji:'🌿', cat:'hair'},
  {id:10,name:'عطر رز فرانسوی',        price:650000, emoji:'🌹', cat:'perfume'},
  {id:11,name:'عطر وانیل شیری',        price:480000, emoji:'🍦', cat:'perfume'},
  {id:12,name:'اسپری بدن لوندر',       price:210000, emoji:'💜', cat:'perfume'},
];

let cart = [];
let currentCat = 'all';

function renderProducts(cat) {
  const list = cat === 'all' ? products : products.filter(p => p.cat === cat);
  document.getElementById('grid').innerHTML = list.map((p, i) => `
    <div class="card" style="animation-delay:${i * 0.05}s">
      <span class="card-emoji">${p.emoji}</span>
      <div class="card-name">${p.name}</div>
      <div class="card-price">${p.price.toLocaleString('fa-IR')} تومان</div>
      <button class="add-btn" onclick="addToCart(${p.id})">+ افزودن به سبد</button>
    </div>
  `).join('');
}

function filter(btn, cat) {
  document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderProducts(cat);
}

function addToCart(id) {
  const p = products.find(x => x.id === id);
  const ex = cart.find(x => x.id === id);
  if (ex) ex.qty++;
  else cart.push({...p, qty:1});
  updateCart();
  showToast(`${p.emoji} ${p.name} به سبد اضافه شد`);
}

function removeFromCart(id) {
  cart = cart.filter(x => x.id !== id);
  updateCart();
}

function updateCart() {
  const count = cart.reduce((s,x) => s + x.qty, 0);
  const total = cart.reduce((s,x) => s + x.price * x.qty, 0);
  document.getElementById('cartCount').textContent = count;

  const itemsEl = document.getElementById('cartItems');
  const totalEl = document.getElementById('cartTotal');
  const btn     = document.getElementById('checkoutBtn');

  if (!cart.length) {
    itemsEl.innerHTML = '<p class="cart-empty">سبد خرید خالی است</p>';
    totalEl.style.display = btn.style.display = 'none';
  } else {
    itemsEl.innerHTML = cart.map(x => `
      <div class="c-item">
        <div class="c-item-info">
          <span class="c-item-name">${x.emoji} ${x.name} × ${x.qty}</span>
          <span class="c-item-price">${(x.price*x.qty).toLocaleString('fa-IR')} تومان</span>
        </div>
        <button class="rm-btn" onclick="removeFromCart(${x.id})">✕</button>
      </div>
    `).join('');
    totalEl.textContent = `جمع کل: ${total.toLocaleString('fa-IR')} تومان`;
    totalEl.style.display = btn.style.display = 'block';
  }
}

function toggleCart() {
  document.getElementById('cartPanel').classList.toggle('open');
  document.getElementById('overlay').classList.toggle('open');
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

function checkout() {
  showToast('✅ سفارش شما ثبت شد!');
  cart = [];
  updateCart();
  toggleCart();
}

renderProducts('all');
</script>
</body>
</html>
