const apiBase = '/api/productos';

async function fetchProductos() {
  const res = await fetch(apiBase);
  return res.json();
}

function showMessage(msg, ok=true) {
  const el = document.getElementById('messages');
  el.textContent = msg;
  el.style.color = ok ? 'green' : 'red';
  setTimeout(()=> el.textContent = '', 3000);
}

function renderList(items) {
  const list = document.getElementById('list');
  if (!items.length) {
    list.innerHTML = '<p>No hay productos.</p>';
    return;
  }
  const rows = items.map(p => `
    <div class="producto" data-id="${p.id_producto}">
      <strong>${p.nombre}</strong> - $${p.precio} - stock: ${p.stock}
      <div>
        <button class="view">Ver</button>
        <button class="edit">Editar</button>
        <button class="delete">Eliminar</button>
      </div>
    </div>
  `).join('');
  list.innerHTML = rows;
}

async function load() {
  try {
    const items = await fetchProductos();
    renderList(items);
  } catch (e) {
    showMessage('Error cargando productos', false);
  }
}

async function createOrUpdate(data) {
  const id = document.getElementById('id').value;
  const method = id ? 'PUT' : 'POST';
  const url = id ? `${apiBase}/${id}` : apiBase;
  const res = await fetch(url, {
    method,
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  if (!res.ok) throw new Error('request failed');
  return res.json();
}

async function remove(id) {
  const res = await fetch(`${apiBase}/${id}`, { method: 'DELETE' });
  if (!res.ok) throw new Error('delete failed');
  return true;
}

document.addEventListener('click', async (e) => {
  if (e.target.matches('.view')) {
    const id = e.target.closest('.producto').dataset.id;
    const res = await fetch(`${apiBase}/${id}`);
    const p = await res.json();
    alert(`${p.nombre}\n${p.descripcion}\nPrecio: ${p.precio}\nStock: ${p.stock}`);
  }
  if (e.target.matches('.edit')) {
    const id = e.target.closest('.producto').dataset.id;
    const res = await fetch(`${apiBase}/${id}`);
    const p = await res.json();
    document.getElementById('id').value = p.id_producto;
    document.getElementById('nombre').value = p.nombre;
    document.getElementById('descripcion').value = p.descripcion || '';
    document.getElementById('precio').value = p.precio;
    document.getElementById('stock').value = p.stock;
  }
  if (e.target.matches('.delete')) {
    if (!confirm('Eliminar producto?')) return;
    const id = e.target.closest('.producto').dataset.id;
    try {
      await remove(id);
      showMessage('Eliminado');
      load();
    } catch (err) {
      showMessage('Error al eliminar', false);
    }
  }
});

document.getElementById('form').addEventListener('submit', async (ev) => {
  ev.preventDefault();
  const data = {
    nombre: document.getElementById('nombre').value,
    descripcion: document.getElementById('descripcion').value,
    precio: document.getElementById('precio').value,
    stock: document.getElementById('stock').value,
  };
  try {
    await createOrUpdate(data);
    showMessage('Guardado');
    document.getElementById('form').reset();
    load();
  } catch (err) {
    showMessage('Error guardando', false);
  }
});

document.getElementById('cancel').addEventListener('click', (e) => {
  document.getElementById('form').reset();
  document.getElementById('id').value = '';
});

load();
