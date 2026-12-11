(() => {
  document.querySelectorAll('[data-product-image]').forEach(img => {
    const fallback = () => { if (!img.dataset.failed) { img.dataset.failed = '1'; img.src = 'detail/images/placeholder.svg'; } };
    img.addEventListener('error', fallback);
    if (img.complete && img.naturalWidth === 0) fallback();
  });
  const key = 'techvault-favorites-v1';
  let saved = new Set();
  try { const data = JSON.parse(localStorage.getItem(key) || '[]'); if (Array.isArray(data)) saved = new Set(data.map(String)); } catch (_) {}
  const catalog = document.querySelector('[data-catalog]');
  const grid = catalog?.querySelector('[data-grid]');
  const cards = grid ? Array.from(grid.querySelectorAll('[data-product]')) : [];
  function refreshCatalog() {
    if (!grid) return;
    const search = catalog.querySelector('[data-search]').value.trim().toLowerCase();
    const sort = catalog.querySelector('[data-sort]').value;
    const only = catalog.dataset.favoritesOnly === '1';
    const list = [...cards];
    if (sort === 'low') list.sort((a,b)=>Number(a.dataset.price)-Number(b.dataset.price));
    if (sort === 'high') list.sort((a,b)=>Number(b.dataset.price)-Number(a.dataset.price));
    if (sort === 'name') list.sort((a,b)=>a.dataset.name.localeCompare(b.dataset.name,'nl'));
    let count = 0;
    for (const card of list) {
      card.hidden = !card.dataset.name.toLowerCase().includes(search) || (only && !saved.has(card.dataset.id));
      if (!card.hidden) count++;
      grid.appendChild(card);
    }
    catalog.querySelector('[data-count]').textContent = count + (count === 1 ? ' product' : ' producten');
    catalog.querySelector('[data-empty]').hidden = count !== 0;
  }
  function paint() {
    document.querySelectorAll('[data-favorite]').forEach(button=>{
      const active = saved.has(button.dataset.favorite);
      button.setAttribute('aria-pressed',String(active));
      button.setAttribute('aria-label',active?'Favoriet verwijderen':'Favoriet toevoegen');
      button.textContent = button.hasAttribute('data-favorite-text') ? (active?'♥ Opgeslagen':'♡ Bewaren') : (active?'♥':'♡');
    });
    document.querySelectorAll('[data-favorite-count]').forEach(el=>el.textContent=saved.size);
    refreshCatalog();
  }
  document.querySelectorAll('[data-favorite]').forEach(button=>button.addEventListener('click',()=>{
    const id=button.dataset.favorite;
    saved.has(id)?saved.delete(id):saved.add(id);
    try { localStorage.setItem(key,JSON.stringify([...saved])); } catch (_) {}
    paint();
  }));
  catalog?.querySelector('[data-search]').addEventListener('input',refreshCatalog);
  catalog?.querySelector('[data-sort]').addEventListener('change',refreshCatalog);
  const menu=document.querySelector('.menu-toggle');
  menu?.addEventListener('click',()=>{const open=menu.getAttribute('aria-expanded')==='true';menu.setAttribute('aria-expanded',String(!open));document.querySelector('#navigation').classList.toggle('open',!open);});
  const qty=document.querySelector('[data-quantity]'), total=document.querySelector('[data-total]');
  if(qty && total) qty.addEventListener('input',()=>{const n=Math.min(99,Math.max(1,Number(qty.value)||1));total.textContent=new Intl.NumberFormat('nl-NL',{style:'currency',currency:'EUR'}).format(n*Number(total.dataset.unit));});
  paint();
})();
