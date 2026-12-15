<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f5f5f7">
<title>Dashboard — LabStock</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{font-family:'Plus Jakarta Sans',sans-serif;color:#1d1d1f;background:#f5f5f7;--blue:#0071e3;--muted:#86868b;--line:#ededf0}
*{box-sizing:border-box}
body{margin:0;font-size:13px}
button,a{font:inherit}
.layout{min-height:100vh}
.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:white;border-right:1px solid var(--line);padding:28px 18px;display:flex;flex-direction:column;z-index:5}
.brand{display:flex;align-items:center;gap:11px;padding:0 10px 38px}
.logo{width:38px;height:38px;border-radius:12px;background:var(--blue);color:white;display:grid;place-items:center;font-size:20px;font-weight:800}
.brand-name{font-size:17px;font-weight:800;letter-spacing:-.7px}
.brand-sub{font-size:9px;color:var(--muted);letter-spacing:1px;margin-top:3px}
.nav-label{font-size:10px;color:#a1a1a6;font-weight:700;letter-spacing:1px;padding:12px}
.nav{display:grid;gap:5px}
.nav a,.logout{padding:12px;border-radius:12px;text-decoration:none;color:#68686e;font-weight:600;display:flex;gap:12px;align-items:center}
.nav a.active{background:#eaf3ff;color:var(--blue)}
.nav a:hover,.logout:hover{background:#f5f7fa}
.nav-icon{width:19px;text-align:center;font-size:17px}
.sidebar-bottom{margin-top:auto}
.logout{width:100%;border:0;background:none;cursor:pointer}
.profile{border-top:1px solid var(--line);padding:18px 8px 0;display:flex;gap:10px;align-items:center}
.avatar{width:38px;height:38px;border-radius:50%;background:#eaf3ff;color:var(--blue);display:grid;place-items:center;font-weight:800}
.profile-name{font-weight:700;font-size:11px}
.profile-role{font-size:10px;color:var(--muted);margin-top:4px}
.main{margin-left:245px;padding:32px 38px;max-width:1700px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
.eyebrow{font-size:10px;color:var(--muted);margin-bottom:8px}
h1{font-size:27px;letter-spacing:-1px;margin:0;font-weight:800}
.date{background:white;border:1px solid var(--line);padding:11px 15px;border-radius:12px;color:#68686e;font-size:11px}
.heading{display:flex;justify-content:space-between;align-items:center;margin:27px 0 14px}
.heading h2{font-size:14px;margin:0;font-weight:800}
.heading span{font-size:10px;color:var(--muted)}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px}
.card{background:white;border:1px solid #00000008;border-radius:20px;padding:21px;box-shadow:0 5px 22px #00000006;min-width:0}
.stat-head{display:flex;justify-content:space-between;align-items:center;color:var(--muted);font-size:11px;font-weight:600}
.stat-icon{width:34px;height:34px;background:#eaf3ff;color:var(--blue);border-radius:11px;display:grid;place-items:center;font-size:16px}
.stat-value{font-size:24px;font-weight:800;letter-spacing:-1px;margin-top:17px;overflow-wrap:anywhere}
.stat-note{font-size:10px;color:var(--muted);margin-top:7px}
.columns{display:grid;grid-template-columns:1.6fr 1fr;gap:16px}
.chart-card{min-height:285px}
.card-title{font-size:13px;font-weight:800}
.card-sub{font-size:10px;color:var(--muted);margin-top:5px}
.chart-head{display:flex;justify-content:space-between;align-items:start}
.chart-total{text-align:right;font-size:17px;font-weight:800}
.chart-total small{display:block;font-size:10px;color:var(--muted);font-weight:500;margin-top:5px}
.chart{height:175px;display:flex;align-items:flex-end;gap:12px;padding:20px 3px 0;border-bottom:1px solid var(--line)}
.bar-col{height:100%;flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:8px}
.bar{width:min(34px,75%);min-height:3px;border-radius:7px 7px 3px 3px;background:linear-gradient(#42a5ff,#0071e3)}
.bar-label{font-size:9px;color:var(--muted)}
.empty{padding:30px 5px;text-align:center;color:var(--muted);font-size:11px}
.data-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:14px 0;border-bottom:1px solid #f0f0f2}
.data-row:last-child{border:0}
.item-name{font-size:11px;font-weight:700}
.item-meta{font-size:10px;color:var(--muted);margin-top:5px}
.stock-count{font-size:10px;font-weight:800;color:#d92d35;background:#fff0f0;padding:7px 9px;border-radius:9px;white-space:nowrap}
.activity{display:flex;align-items:center;gap:10px;padding:12px 0;border-bottom:1px solid #f0f0f2}
.activity:last-child{border:0}
.activity-icon{width:32px;height:32px;border-radius:10px;background:#eaf3ff;color:var(--blue);display:grid;place-items:center;flex-shrink:0}
.activity-info{flex:1;min-width:0}
.activity-name{font-size:11px;font-weight:700}
.activity-meta{font-size:10px;color:var(--muted);margin-top:4px}
.activity-qty{font-size:10px;font-weight:800;white-space:nowrap}
.bottom{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px}
.error{background:#fff0f0;color:#b4232b;border-radius:12px;padding:13px;margin-bottom:15px}
.mobile-menu{display:none}
.footer{font-size:10px;color:#a0a0a5;padding:25px 2px}
@media(max-width:1100px){.stats{grid-template-columns:repeat(2,1fr)}.main{padding:25px}}
@media(max-width:760px){.sidebar{transform:translateX(-100%);transition:.2s;box-shadow:10px 0 30px #0001}.sidebar.open{transform:translateX(0)}.main{margin:0;padding:22px 15px}.mobile-menu{display:grid;place-items:center;width:38px;height:38px;border:0;background:white;border-radius:11px;margin-right:10px}.top-left{display:flex;align-items:center}.topbar{justify-content:flex-start}.date{display:none}.columns,.bottom{grid-template-columns:1fr}.card{padding:17px}.stat-value{font-size:21px}}
</style>
</head>
<body>
<div class="layout">
<aside class="sidebar" id="sidebar">
 <div class="brand"><div class="logo">L</div><div><div class="brand-name">LabStock</div><div class="brand-sub">INVENTORY MANAGEMENT</div></div></div>
 <div class="nav-label">MENU UTAMA</div>
 <nav class="nav">
  <a class="active" href="/admin/dashboard"><span class="nav-icon">⌂</span>Dashboard</a>
  <a href="#inventory"><span class="nav-icon">▦</span>Inventaris</a>
  <a href="#categories"><span class="nav-icon">▤</span>Kategori</a>
  <a href="#stock"><span class="nav-icon">◷</span>Stok Menipis</a>
  <a href="#reports"><span class="nav-icon">▥</span>Laporan</a>
 </nav>
 <div class="sidebar-bottom">
  <div class="nav-label">AKUN</div>
  <button class="logout" id="logout">↪ &nbsp; Keluar</button>
  <div class="profile"><div class="avatar" id="avatar">A</div><div><div class="profile-name" id="profileName">Administrator</div><div class="profile-role">Administrator</div></div></div>
 </div>
</aside>
<main class="main">
 <header class="topbar">
  <div class="top-left"><button class="mobile-menu" id="menu">☰</button><div><div class="eyebrow">LABSTOCK / OVERVIEW</div><h1>Dashboard</h1></div></div>
  <div class="date" id="date"></div>
 </header>
 <div id="error"></div>
 <div class="heading"><h2>Ringkasan inventaris</h2><span>Data database terkini</span></div>
 <section class="stats" id="inventory">
  <article class="card"><div class="stat-head">Total Barang <span class="stat-icon">▦</span></div><div class="stat-value" id="items">—</div><div class="stat-note">Jenis barang terdaftar</div></article>
  <article class="card"><div class="stat-head">Total Kuantitas <span class="stat-icon">▤</span></div><div class="stat-value" id="quantity">—</div><div class="stat-note">Unit barang dalam inventaris</div></article>
  <article class="card"><div class="stat-head">Stok Menipis <span class="stat-icon">◷</span></div><div class="stat-value" id="low">—</div><div class="stat-note">Barang pada batas minimum</div></article>
  <article class="card"><div class="stat-head">Nilai Inventaris <span class="stat-icon">◈</span></div><div class="stat-value" id="value">—</div><div class="stat-note">Harga dikali kuantitas</div></article>
 </section>
 <div class="heading" id="reports"><h2>Performa penjualan</h2><span>7 hari terakhir</span></div>
 <section class="columns">
  <article class="card chart-card"><div class="chart-head"><div><div class="card-title">Grafik penjualan</div><div class="card-sub">Pesanan berstatus paid</div></div><div class="chart-total" id="month">—<small>Penjualan bulan ini</small></div></div><div id="chart" class="empty">Memuat data...</div></article>
  <article class="card" id="categories"><div class="card-title">Ringkasan lainnya</div><div class="card-sub">Informasi dari database</div>
   <div class="data-row"><div><div class="item-name">Total kategori</div><div class="item-meta">Kategori terdaftar</div></div><b id="categoryCount">—</b></div>
   <div class="data-row"><div><div class="item-name">Penjualan hari ini</div><div class="item-meta">Pesanan lunas</div></div><b id="todaySales">—</b></div>
   <div class="data-row"><div><div class="item-name">Pesanan hari ini</div><div class="item-meta">Jumlah pesanan lunas</div></div><b id="todayOrders">—</b></div>
   <div class="data-row"><div><div class="item-name">Administrator</div><div class="item-meta">Akun yang login</div></div><b id="admin">—</b></div>
  </article>
 </section>
 <section class="bottom">
  <article class="card" id="stock"><div class="card-title">Perhatian stok</div><div class="card-sub">Barang pada batas minimum</div><div id="stockList"><div class="empty">Memuat data stok...</div></div></article>
  <article class="card"><div class="card-title">Transaksi terbaru</div><div class="card-sub">Aktivitas stok masuk dan keluar</div><div id="activity"><div class="empty">Memuat aktivitas...</div></div></article>
 </section>
 <footer class="footer">© <span id="year"></span> LabStock · Inventory Management System</footer>
</main>
</div>
<script>
(() => {
'use strict';
const key='labstock_admin_token';
const token=sessionStorage.getItem(key);
const $=id=>document.getElementById(id);
const fmt=n=>new Intl.NumberFormat('id-ID').format(Number(n||0));
const money=n=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(Number(n||0));
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
$('date').textContent=new Intl.DateTimeFormat('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}).format(new Date());
$('year').textContent=new Date().getFullYear();
if(!token){location.replace('/admin/login');return;}

async function request(url,options={}){
 const response=await fetch(url,{...options,headers:{Accept:'application/json',Authorization:'Bearer '+token,...(options.headers||{})}});
 const result=await response.json().catch(()=>({}));
 if(response.status===401||response.status===403){sessionStorage.removeItem(key);location.replace('/admin/login');throw Error('Sesi login berakhir.');}
 if(!response.ok||result.success===false)throw Error(result.message||'Gagal mengambil data dashboard.');
 return result.data??result;
}
function chart(rows){
 const el=$('chart');
 if(!rows.length){el.className='empty';el.textContent='Belum ada penjualan selama 7 hari terakhir.';return;}
 const max=Math.max(1,...rows.map(x=>Number(x.total)));
 el.className='chart';
 el.innerHTML=rows.map(x=>{
  const d=new Date(x.sale_date+'T00:00:00');
  const label=new Intl.DateTimeFormat('id-ID',{day:'numeric',month:'short'}).format(d);
  const height=Math.max(4,Number(x.total)/max*130);
  return `<div class="bar-col" title="${esc(money(x.total))}"><div class="bar" style="height:${height}px"></div><div class="bar-label">${esc(label)}</div></div>`;
 }).join('');
}
function stock(rows){
 $('stockList').innerHTML=rows.length?rows.map(x=>`<div class="data-row"><div><div class="item-name">${esc(x.name)}</div><div class="item-meta">${esc(x.item_code)} · ${esc(x.category_name||'Tanpa kategori')}</div></div><span class="stock-count">${fmt(x.quantity)} / ${fmt(x.minimum_stock)}</span></div>`).join(''):'<div class="empty">Tidak ada stok yang mencapai batas minimum.</div>';
}
function activity(rows){
 const names={stock_in:'Stok masuk',stock_out:'Stok keluar',adjustment:'Penyesuaian'};
 const symbols={stock_in:'↓',stock_out:'↑',adjustment:'↔'};
 $('activity').innerHTML=rows.length?rows.map(x=>{
  const d=new Date(String(x.created_at).replace(' ','T'));
  const time=isNaN(d)?x.created_at:new Intl.DateTimeFormat('id-ID',{day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'}).format(d);
  return `<div class="activity"><div class="activity-icon">${symbols[x.transaction_type]||'•'}</div><div class="activity-info"><div class="activity-name">${esc(x.item_name)}</div><div class="activity-meta">${esc(names[x.transaction_type]||x.transaction_type)} · ${esc(time)}</div></div><div class="activity-qty">${fmt(x.quantity)} unit</div></div>`;
 }).join(''):'<div class="empty">Belum ada transaksi.</div>';
}
async function load(){
 try{
  const d=await request('/api/v1/admin/dashboard');
  const i=d.inventory||{},s=d.sales||{},a=d.admin||{};
  $('items').textContent=fmt(i.total_items);
  $('quantity').textContent=fmt(i.total_quantity);
  $('low').textContent=fmt(i.low_stock);
  $('value').textContent=money(i.inventory_value);
  $('categoryCount').textContent=fmt(i.total_categories);
  $('todaySales').textContent=money(s.today);
  $('todayOrders').textContent=fmt(s.today_orders);
  $('month').innerHTML=esc(money(s.this_month))+'<small>Penjualan bulan ini</small>';
  const name=a.name||'Administrator';
  $('profileName').textContent=name;
  $('admin').textContent=name;
  $('avatar').textContent=name.trim().charAt(0).toUpperCase();
  chart(s.daily||[]);
  stock(d.low_stock_items||[]);
  activity(d.recent_transactions||[]);
 }catch(e){$('error').innerHTML='<div class="error">'+esc(e.message)+'</div>';}
}
$('logout').addEventListener('click',async()=>{
 try{await fetch('/api/v1/auth/logout',{method:'POST',headers:{Authorization:'Bearer '+token,Accept:'application/json'}});}
 finally{sessionStorage.removeItem(key);location.replace('/admin/login');}
});
$('menu').addEventListener('click',()=>$('sidebar').classList.toggle('open'));
document.querySelectorAll('.nav a').forEach(a=>a.addEventListener('click',()=>$('sidebar').classList.remove('open')));
load();
})();
</script>
</body>
</html>