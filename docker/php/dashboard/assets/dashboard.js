// =================================================================================
// Dashboard de StackHub
// =================================================================================

// UIkit no trae estos dos iconos.
UIkit.icon.add({
  moon: '<svg width="20" height="20" viewBox="0 0 20 20"><path fill="none" stroke="#000" stroke-width="1.1" d="M16.5 12.2A7 7 0 0 1 7.8 3.5a7 7 0 1 0 8.7 8.7z"/></svg>',
  sun: '<svg width="20" height="20" viewBox="0 0 20 20"><circle fill="none" stroke="#000" stroke-width="1.1" cx="10" cy="10" r="3.6"/><path fill="none" stroke="#000" stroke-width="1.1" d="M10 1.5V4M10 16v2.5M1.5 10H4M16 10h2.5M4 4l1.7 1.7M14.3 14.3 16 16M4 16l1.7-1.7M14.3 5.7 16 4"/></svg>',
});

// ---------------------------------------------------------------------------------
// Modo claro u oscuro. El navegador recuerda la elección.
// ---------------------------------------------------------------------------------
document.getElementById('theme').addEventListener('click', () => {
  const root = document.documentElement;
  root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
  localStorage.setItem('stackhub-theme', root.dataset.theme);
});

// ---------------------------------------------------------------------------------
// Copiar la dirección de las bases y Redis
// ---------------------------------------------------------------------------------
async function copy(text) {
  // El portapapeles moderno solo existe en https y en localhost, y el navegador puede negarlo.
  try {
    return await navigator.clipboard.writeText(text);
  } catch {
    // Se copia con el método anterior.
  }
  const field = document.createElement('textarea');
  field.value = text;
  document.body.append(field);
  field.select();
  document.execCommand('copy');
  field.remove();
}

for (const button of document.querySelectorAll('[data-copy]')) {
  button.addEventListener('click', async () => {
    await copy(button.dataset.copy);
    UIkit.notification({
      message: `
        <div class="uk-flex uk-flex-middle">
          <span class="sh-icon uk-border-rounded uk-flex-none uk-margin-small-right" uk-icon="copy"></span>
          <div>
            <div class="uk-text-bold">URL Copiada exitosamente</div>
            <div class="uk-text-small uk-text-muted">Se ha copiado exitosamente la URL al portapapeles</div>
          </div>
        </div>`,
      pos: 'top-center',
      timeout: 3000,
    });
  });
}

// ---------------------------------------------------------------------------------
// Estado de los servicios. Se revisa al abrir y cada 15 segundos.
// ---------------------------------------------------------------------------------
const cards = [...document.querySelectorAll('[data-service]')];

async function check(card) {
  let running = false;
  try {
    const response = await fetch(`/_stackhub/status.php?service=${card.dataset.service}`);
    running = (await response.json()).running === true;
  } catch {
    // Sin respuesta, el contenedor php también está apagado.
  }
  const status = card.querySelector('.sh-status');
  const text = running ? 'Encendido' : 'Apagado';
  if (status.textContent !== text) {
    // Cierra el tooltip si está abierto, para que no se quede con el texto anterior.
    UIkit.tooltip(status)?.hide();
    status.textContent = text;
    status.setAttribute('uk-tooltip', `pos: bottom; title: El contenedor está ${running ? 'encendido' : 'apagado. Enciéndelo desde Docker'}`);
  }
  status.classList.toggle('sh-on', running);
  status.classList.toggle('sh-off', !running);
  return running;
}

async function checkAll() {
  const results = await Promise.all(cards.map(check));
  const running = results.filter(Boolean).length;
  const stopped = cards.length - running;
  document.getElementById('running').textContent = running;
  document.getElementById('summary').textContent = stopped === 0
    ? 'Tu ambiente está listo'
    : stopped === 1 ? 'Hay 1 servicio apagado' : `Hay ${stopped} servicios apagados`;
}

if (cards.length > 0) {
  checkAll();
  setInterval(() => document.hidden || checkAll(), 15000);
}

// ---------------------------------------------------------------------------------
// Proyectos: buscador, filtro por tipo y actualización de la lista
// ---------------------------------------------------------------------------------
const search = document.getElementById('search');
const selected = new Set();

function filterProjects() {
  const text = search.value.trim().toLowerCase();
  const rows = [...document.querySelectorAll('#projects tr')];
  for (const row of rows) {
    const matchesType = selected.size === 0 || selected.has(row.dataset.type);
    // Nombre, tipo y ruta
    const content = [...row.cells].slice(0, 3).map((cell) => cell.textContent).join(' ').toLowerCase();
    row.hidden = !matchesType || !content.includes(text);
  }
  for (const tag of document.querySelectorAll('#tags [data-type]')) {
    tag.setAttribute('aria-pressed', selected.has(tag.dataset.type));
  }
  const empty = document.getElementById('empty');
  if (empty) {
    empty.hidden = rows.some((row) => !row.hidden);
  }
}

// Lee de nuevo la carpeta sin recargar la página. Conserva la búsqueda y los filtros.
async function refreshProjects() {
  const response = await fetch('/proyectos', { cache: 'no-store' });
  if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
  }
  const page = new DOMParser().parseFromString(await response.text(), 'text/html');
  for (const id of ['count', 'tags', 'list']) {
    document.getElementById(id).innerHTML = page.getElementById(id).innerHTML;
  }
  for (const type of selected) {
    if (!document.querySelector(`#tags [data-type="${type}"]`)) {
      selected.delete(type);
    }
  }
  filterProjects();
}

if (search) {
  search.form.addEventListener('submit', (event) => event.preventDefault());
  search.addEventListener('input', filterProjects);
  document.getElementById('tags').addEventListener('click', (event) => {
    const type = event.target.dataset.type;
    if (type) {
      selected.has(type) ? selected.delete(type) : selected.add(type);
      filterProjects();
    }
  });
}

// ---------------------------------------------------------------------------------
// Botón de actualizar: la lista en Proyectos y el estado en Servicios.
// Mientras carga, el botón gira y el contenido se muestra como skeleton.
// ---------------------------------------------------------------------------------
const main = document.querySelector('main');

function setLoading(loading) {
  document.body.classList.toggle('sh-loading', loading);
  main.setAttribute('aria-busy', loading);
}

for (const button of document.querySelectorAll('.sh-refresh')) {
  button.addEventListener('click', async () => {
    if (document.body.classList.contains('sh-loading')) {
      return;
    }
    if (button.closest('#menu')) {
      UIkit.offcanvas('#menu').hide();
    }
    setLoading(true);
    // Dura al menos 800 ms para que se note.
    const [result] = await Promise.allSettled([
      search ? refreshProjects() : checkAll(),
      new Promise((done) => setTimeout(done, 800)),
    ]);
    setLoading(false);
    if (result.status === 'rejected') {
      UIkit.notification({ message: 'No se pudo actualizar. Revisa que el contenedor php esté encendido.', status: 'danger', pos: 'top-center', timeout: 4000 });
    }
  });
}
