const API = 'api';
const $ = (id) => document.getElementById(id);
let products = [];
let isAdmin = false;
let cart = JSON.parse(localStorage.getItem('compularedo_cart') || '[]');

const imageByCategory = {
  Laptops: 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=700&q=80',
  Computadoras: 'https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=700&q=80',
  Periféricos: 'https://images.unsplash.com/photo-1527814050087-3793815479db?auto=format&fit=crop&w=700&q=80',
  Accesorios: 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=700&q=80'
};
imageByCategory.Accesorios = 'https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=700&q=80';

function escapeHTML(value) {
  return String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}
function money(value) { return `S/ ${Number(value).toFixed(2)}`; }
async function api(url, options = {}) {
  const response = await fetch(`${API}/${url}`, {
    credentials: 'same-origin',
    headers: {'Content-Type':'application/json', ...(options.headers || {})},
    ...options
  });
  const data = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(data.error || 'Ocurrió un error al comunicarse con el servidor.');
  return data;
}
async function loadProducts() {
  try { products = await api('productos.php'); renderProducts(); }
  catch (error) { $('productGrid').innerHTML = `<p class="empty">No se pudo cargar el catálogo. ${escapeHTML(error.message)}<br>Verifica que Apache, MySQL y la base de datos estén activos.</p>`; }
}
function productImage(product) {
  const key = product.categoria || 'Accesorios';
  return imageByCategory[key] || imageByCategory.Accesorios;
}
function renderProducts() {
  const q = $('searchInput').value.toLowerCase().trim();
  const cat = $('categoryFilter').value;
  const list = products.filter(p => (cat === 'Todos' || p.categoria === cat) && `${p.nombre} ${p.descripcion}`.toLowerCase().includes(q));
  $('productGrid').innerHTML = list.length ? list.map(p => `
    <article class="product">
      <div class="product-art"><img src="${productImage(p)}" alt="${escapeHTML(p.nombre)}" loading="lazy"></div>
      <div class="product-info">
        <div><h3>${escapeHTML(p.nombre)}</h3><p>${escapeHTML(p.descripcion)}</p></div>
        <div><div class="product-bottom"><span class="price">${money(p.precio)}</span><span class="stock">${escapeHTML(p.stock)}</span></div>
        <button class="add-cart" onclick="addToCart(${Number(p.id)})">🛒 Agregar al carrito</button></div>
      </div>
    </article>`).join('') : '<div class="empty">No se encontraron productos con esos filtros.</div>';
}
$('searchInput').addEventListener('input', renderProducts);
$('categoryFilter').addEventListener('change', renderProducts);

// Carrito de consulta guardado en el navegador
function saveCart() {
  localStorage.setItem('compularedo_cart', JSON.stringify(cart));
  updateCart();
}
function addToCart(id) {
  const product = products.find(p => Number(p.id) === Number(id));
  if (!product) return;
  const item = cart.find(p => Number(p.id) === Number(id));
  if (item) item.cantidad += 1;
  else cart.push({id:Number(product.id), nombre:product.nombre, precio:Number(product.precio), cantidad:1});
  saveCart();
  $('cartBtn').classList.add('cart-added');
  setTimeout(() => $('cartBtn').classList.remove('cart-added'), 450);
}
function removeFromCart(id) {
  cart = cart.filter(p => Number(p.id) !== Number(id));
  saveCart();
}
function updateCart() {
  const count = cart.reduce((sum, item) => sum + item.cantidad, 0);
  $('cartCount').textContent = count;
  $('cartItems').innerHTML = cart.length ? cart.map(item => `
    <div class="cart-row"><div><strong>${escapeHTML(item.nombre)}</strong><small>${item.cantidad} × ${money(item.precio)}</small></div>
    <div><b>${money(item.precio * item.cantidad)}</b> <button class="cart-remove" onclick="removeFromCart(${Number(item.id)})">Quitar</button></div></div>`).join('') : '<p class="empty">Tu carrito está vacío. Agrega productos del catálogo.</p>';
  const total = cart.reduce((sum, item) => sum + item.precio * item.cantidad, 0);
  $('cartTotal').textContent = money(total);
}
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
$('cartBtn').onclick = () => { updateCart(); $('cartModal').classList.add('show'); };
$('closeCart').onclick = () => $('cartModal').classList.remove('show');
$('cartModal').addEventListener('click', e => { if (e.target === $('cartModal')) $('cartModal').classList.remove('show'); });
$('cartRequestBtn').onclick = () => {
  if (!cart.length) { alert('Agrega al menos un producto al carrito.'); return; }
  const summary = cart.map(p => `${p.nombre} x${p.cantidad} (${money(p.precio * p.cantidad)})`).join(', ');
  $('problem').value = `Quisiera consultar por estos productos: ${summary}.`;
  $('serviceType').value = 'Otro';
  $('equipment').value = 'Otro equipo';
  $('cartModal').classList.remove('show');
  document.getElementById('solicitud').scrollIntoView({behavior:'smooth'});
};

// Registro de solicitudes en la base de datos
$('requestForm').addEventListener('submit', async (event) => {
  event.preventDefault();
  const solicitud = {
    nombre: $('clientName').value.trim(), telefono: $('clientPhone').value.trim(),
    equipo: $('equipment').value, servicio: $('serviceType').value, descripcion: $('problem').value.trim()
  };
  const feedback = $('requestFeedback');
  feedback.textContent = 'Enviando solicitud...';
  try {
    const result = await api('solicitudes.php', {method:'POST', body:JSON.stringify(solicitud)});
    event.target.reset();
    feedback.textContent = result.message || '¡Solicitud registrada correctamente!';
    feedback.classList.add('success-message');
  } catch (error) {
    feedback.textContent = error.message;
    feedback.classList.remove('success-message');
  }
});

$('menuBtn').onclick = () => $('navLinks').classList.toggle('open');
document.querySelectorAll('#navLinks a').forEach(a => a.addEventListener('click', () => $('navLinks').classList.remove('open')));
$('year').textContent = new Date().getFullYear();
$('adminLink').onclick = (e) => { e.preventDefault(); $('adminModal').classList.add('show'); $('adminLogin').hidden = false; $('adminPanel').hidden = true; };
$('closeAdmin').onclick = () => $('adminModal').classList.remove('show');
$('adminModal').addEventListener('click', e => { if (e.target === $('adminModal')) $('adminModal').classList.remove('show'); });

$('loginBtn').onclick = async () => {
  try {
    await api('auth.php', {method:'POST', body:JSON.stringify({usuario:$('adminUser').value.trim(), password:$('adminPassword').value})});
    isAdmin = true; $('adminLogin').hidden = true; $('adminPanel').hidden = false; await renderAdmin();
  } catch (error) { alert(error.message); }
};
$('logoutBtn').onclick = async () => {
  try { await api('auth.php', {method:'DELETE'}); } catch (_) {}
  isAdmin = false; $('adminPanel').hidden = true; $('adminLogin').hidden = false; $('adminPassword').value = '';
};
$('productForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const producto = {nombre:$('pName').value.trim(), categoria:$('pCategory').value, precio:Number($('pPrice').value), stock:$('pStock').value.trim(), descripcion:$('pDescription').value.trim()};
  try { await api('productos.php', {method:'POST', body:JSON.stringify(producto)}); e.target.reset(); await loadProducts(); await renderAdmin(); alert('Producto agregado correctamente.'); }
  catch (error) { alert(error.message); }
});
async function deleteProduct(id) {
  if (!confirm('¿Eliminar este producto del catálogo?')) return;
  try { await api(`productos.php?id=${encodeURIComponent(id)}`, {method:'DELETE'}); await loadProducts(); await renderAdmin(); }
  catch (error) { alert(error.message); }
}
window.deleteProduct = deleteProduct;
async function renderAdmin() {
  if (!isAdmin) return;
  try {
    const data = await api('solicitudes.php');
    $('adminProducts').innerHTML = products.map(p => `<tr><td>${escapeHTML(p.nombre)}</td><td>${money(p.precio)}</td><td><button class="close" onclick="deleteProduct(${Number(p.id)})">Eliminar</button></td></tr>`).join('') || '<tr><td colspan="3">Sin productos.</td></tr>';
    $('adminRequests').innerHTML = data.length ? data.map(r => `<div style="padding:12px;border:1px solid var(--line);border-radius:10px;margin:8px 0"><b>${escapeHTML(r.nombre)}</b> · ${escapeHTML(r.telefono)}<br><small>${escapeHTML(r.fecha)} · ${escapeHTML(r.equipo)} · ${escapeHTML(r.servicio)}</small><p style="margin:6px 0">${escapeHTML(r.descripcion)}</p></div>`).join('') : '<p class="note">Todavía no hay solicitudes registradas.</p>';
  } catch (error) { alert(error.message); }
}
updateCart();
loadProducts();
