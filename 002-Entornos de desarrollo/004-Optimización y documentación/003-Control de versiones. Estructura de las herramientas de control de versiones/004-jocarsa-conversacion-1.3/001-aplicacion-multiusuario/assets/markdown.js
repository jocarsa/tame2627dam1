/* Render Markdown into a restricted HTML tree. Never insert parser HTML directly. */
(() => {
  const allowed = new Set('P BR HR H1 H2 H3 H4 H5 H6 STRONG B EM I DEL S BLOCKQUOTE UL OL LI PRE CODE TABLE THEAD TBODY TR TH TD A'.split(' '));
  function safeTree(html) {
    const template = document.createElement('template');
    template.innerHTML = html;
    function copy(node, parent) {
      if (node.nodeType === 3) { parent.append(document.createTextNode(node.data)); return; }
      if (node.nodeType !== 1) return;
      if (!allowed.has(node.tagName)) { parent.append(document.createTextNode(node.textContent)); return; }
      const el = document.createElement(node.tagName.toLowerCase());
      if (node.tagName === 'A') {
        try { const url = new URL(node.getAttribute('href') || '', document.baseURI); if (['http:', 'https:', 'mailto:'].includes(url.protocol)) { el.href = url.href; el.rel = 'noopener noreferrer'; } } catch (_) {}
      }
      if (node.tagName === 'OL' && /^\d{1,9}$/.test(node.getAttribute('start') || '')) el.start = Number(node.getAttribute('start'));
      for (const child of node.childNodes) copy(child, el);
      parent.append(el);
    }
    const fragment = document.createDocumentFragment();
    for (const child of template.content.childNodes) copy(child, fragment);
    return fragment;
  }
  if (!window.marked) return;
  for (const article of document.querySelectorAll('article.assistant')) {
    try {
      const renderer = new marked.Renderer();
      renderer.html = raw => raw.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      const html = marked.parse(article.textContent, {renderer, gfm:true, headerIds:false, mangle:false});
      article.replaceChildren(safeTree(html));
      article.classList.add('markdown');
      for (const table of article.querySelectorAll('table')) { const wrap = document.createElement('div'); wrap.className='tabla-markdown'; table.before(wrap); wrap.append(table); }
    } catch (error) { console.warn('Markdown:', error); }
  }
})();
