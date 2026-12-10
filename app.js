let writable=false;
function exportActivity(n,empty=false){const i=n.querySelector(':scope > .pair-row .inline-project-title');const c=rowChoices.get(n.dataset.key);return i?.value.trim()? [i.value.trim(),...(c?.tipos||[]),...(c?.evaluaciones||[]).map(e=>'E'+e)].join(' · '):(empty?'':'—')}
let overview=false,tree=[];const tipo=new Set(),evaluation=new Set(),rowChoices=new Map();
function syncStatus(message){document.querySelector('#sync').textContent=message;}
async function api(payload){const r=await fetch('api.php',{cache:'no-store',signal:AbortSignal.timeout(60000),...(payload?{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)}:{})});const raw=await r.text();let result;try{result=JSON.parse(raw)}catch{throw Error('HTTP '+r.status+': respuesta PHP no válida: '+raw.slice(0,200))}if(!r.ok||!result.ok)throw Error(result.error||('HTTP '+r.status));return result;}

const kindLabel=()=>tipo.size?[...tipo].join(' / '):'Actividades';
function el(tag,cls,text){const n=document.createElement(tag);if(cls)n.className=cls;if(text!==undefined)n.textContent=text;return n}
function renderOverview(){const panel=document.querySelector('#evaluation-overview');panel.replaceChildren();const entries=[],q=document.querySelector('#search').value.trim().toLowerCase();function walk(nodes,path=[]){for(const n of nodes){const full=[...path,n.title],c=rowChoices.get(n.key);if(c?.titulo.trim()&&(!tipo.size||c.tipos.some(t=>tipo.has(t)))&&(!evaluation.size||c.evaluaciones.some(e=>evaluation.has(e)))&&[...full,c.titulo].join(' ').toLowerCase().includes(q))entries.push({n,full,c});walk(n.children,full)}}walk(tree);const heading=el('div','overview-heading');heading.append(el('h2','',`Evaluaciones ${[...evaluation].join(', ')||'Todas'} · ${kindLabel()}`),el('span','',`${entries.length} actividades`));panel.append(heading);for(const {n,full,c} of entries){const row=el('article','overview-row');row.style.setProperty('--hue',n.hue);const copy=el('div','overview-copy');copy.append(el('small','',full.join(' / ')),el('strong','',c.titulo));row.append(copy,...c.tipos.map(t=>el('span','overview-tag',t)),...c.evaluaciones.map(e=>el('span','overview-tag','E'+e)));panel.append(row)}if(!entries.length)panel.append(el('p','overview-empty','No hay actividades asignadas a esta selección.'));}
function syncPills(){}
function render(){
 if(overview){renderOverview();return;}
 const root=document.querySelector('#map');root.replaceChildren();
 function rows(nodes,parent,depth=0,path=[]){for(const n of nodes){
 const section=el('section','pair-node depth-'+depth);section.dataset.key=n.key;section.dataset.level=depth;section.dataset.hasDate=n.date?'1':'0';section.dataset.search=[...path,n.title].join(' ').toLowerCase();
 for(const [k,v] of Object.entries({hue:n.hue,sat:Math.max(42,64-depth*3)+'%',light:Math.min(92,78+depth*3)+'%',depth}))section.style.setProperty('--'+k,v);
 const row=el('div','pair-row'),cell=el('div','curriculum-cell'),toggle=el('button','toggle'+(n.children.length?'':' empty'),n.children.length?'▾':'•'),copy=el('div','cell-copy'),link=el('a','folder-link',n.title);if(writable && n.url && n.url.startsWith('./'))link.href=n.url;else link.setAttribute('aria-disabled','true');copy.append(el('span','level-label','NIVEL '+(depth+1)),link);cell.append(toggle,copy);
 const date=el('div','date-cell',n.date||'—'),project=el('div','project-cell'),input=el('input','inline-project-title');input.type='text';input.readOnly=!writable;input.dataset.key=n.key;const c=rowChoices.get(n.key)||{titulo:'',tipos:[],evaluaciones:[]};input.value=c.titulo;input.placeholder='Escribe la actividad…';input.setAttribute('aria-label','Actividad para '+n.title);const controls=el('div','row-controls');
 for(const [field,choices] of [['tipos',[['ejercicios','Ejercicio'],['proyectos','Proyecto']]],['evaluaciones',[[1,'1'],[2,'2'],[3,'3']]]]){const group=el('div','pills row-pills');for(const [v,label] of choices){const b=el('label','chip');const check=el('input');check.type='checkbox';check.disabled=!writable;check.dataset.field=field;check.value=v;check.checked=c[field].includes(v);b.append(check,el('span','',label));group.append(b)}controls.append(group)}
 project.append(input,controls,el('span','save-state'));row.append(cell,date,project);section.append(row);parent.append(section);
 if(n.children.length){const children=el('div','pair-children');section.append(children);rows(n.children,children,depth+1,[...path,n.title])}
 }} rows(tree,root);
 document.querySelector('.topbar h1').textContent='Currículo ↔ Actividades';document.querySelector('.column-heads>div:last-child').textContent='ACTIVIDADES ASOCIADAS';
}
async function boot(){
 let data=null,reason='';
 try{const j=await fetch('data.json',{cache:'no-store',signal:AbortSignal.timeout(10000)});if(j.ok){const d=await j.json();if(Array.isArray(d.tree)&&Array.isArray(d.chips))data=d;}}catch(e){reason=e.message;}
 if(location.protocol!=='file:')try{const result=await api();if(result.writable!==true||!Array.isArray(result.snapshot?.tree)||!Array.isArray(result.snapshot?.chips))throw Error('API incompatible');data=result.snapshot;writable=true;}catch(e){reason=e.message;}
 if(!data){document.querySelector('#map').textContent='No hay un JSON válido disponible. '+(location.protocol==='file:'?'Abre la carpeta mediante un servidor HTTP local.':reason);syncStatus('Sin datos');return;}
 tree=data.tree;for(const c of data.chips)rowChoices.set(c.node_key,c);
 document.body.classList.toggle('readonly-mode',!writable);document.querySelector('#mode').textContent=writable?'Lectura y escritura':'Solo lectura';document.querySelector('#mode').title=writable?'SQLite y JSON disponibles':reason;syncStatus(data.generated_at?'Datos: '+new Date(data.generated_at).toLocaleString('es-ES'):'');
 render();init();for(const b of document.querySelectorAll('.selectors input[type=checkbox]'))b.addEventListener('change',()=>{const set=b.closest('#kind')?tipo:evaluation;const v=b.closest('#kind')?b.value:Number(b.value);b.checked?set.add(v):set.delete(v);if(overview)renderOverview();});
}
let applyView=()=>{};
function init(){
const map = document.querySelector('#map');
const STORAGE_KEY = 'jocarsa-project-map-collapsed-v1';
let collapsed=new Set();try{collapsed=new Set(JSON.parse(localStorage.getItem(STORAGE_KEY)||'[]'));}catch{}

function rememberCollapse(){
  try{localStorage.setItem(STORAGE_KEY, JSON.stringify([...collapsed]));}catch{}
}
function applyCollapse(){
  document.querySelectorAll('.pair-node').forEach(node => {
    node.classList.toggle('collapsed', collapsed.has(node.dataset.key));
  });
}
applyCollapse();

map.addEventListener('click', e => {
  const toggle = e.target.closest('.toggle:not(.empty)');
  if(!toggle) return;
  e.stopPropagation();
  const node = toggle.closest('.pair-node');
  node.classList.toggle('collapsed');
  if(node.classList.contains('collapsed')) collapsed.add(node.dataset.key);
  else collapsed.delete(node.dataset.key);
  rememberCollapse();
});

let queue=Promise.resolve();
 document.querySelector('#overview-toggle').onclick=async()=>{await queue;overview=!overview;document.body.classList.toggle('overview-mode',overview);document.body.classList.remove('mindmap-mode');document.querySelector('#mindmap-toggle').textContent='Mapa mental';document.querySelector('#mindmap-toggle').setAttribute('aria-pressed','false');document.querySelector('#evaluation-overview').hidden=!overview;document.querySelector('#overview-toggle').textContent=overview?'Volver al currículo':'Resumen de evaluación';render();if(!overview)applyView();};
const pending=new Map();
function saveTitle(input){if(!writable)return;const key=input.dataset.key,cell=input.closest('.project-cell'),c={node_key:key,titulo:input.value,tipos:[...cell.querySelectorAll('[data-field=tipos]:checked')].map(x=>x.value),evaluaciones:[...cell.querySelectorAll('[data-field=evaluaciones]:checked')].map(x=>Number(x.value))};const prev=rowChoices.get(key);if(prev&&JSON.stringify([prev.titulo,prev.tipos,prev.evaluaciones])===JSON.stringify([c.titulo,c.tipos,c.evaluaciones])&&!pending.has(key))return;rowChoices.set(key,c);pending.set(key,c);const state=cell.querySelector('.save-state');state.textContent='guardando…';queue=queue.then(async()=>{try{await api(c);if(pending.get(key)===c){pending.delete(key);state.textContent='guardado';syncStatus('Guardado en SQLite y JSON');}}catch(e){state.textContent='error al guardar';syncStatus(e.message);}});}
map.addEventListener('change',e=>{if(e.target.matches('.row-pills input'))saveTitle(e.target.closest('.project-cell').querySelector('.inline-project-title'));});
map.addEventListener('input',e=>{if(e.target.matches('.inline-project-title'))saveTitle(e.target)});
map.addEventListener('focusout',e=>{if(e.target.matches('.inline-project-title'))saveTitle(e.target)});
map.addEventListener('keydown',e=>{if(e.target.matches('.inline-project-title')&&e.key==='Enter'){e.preventDefault();e.target.blur()}});
window.addEventListener('beforeunload',e=>{if(pending.size){e.preventDefault();e.returnValue=''}});
document.querySelector('#expand').onclick=()=>{
  collapsed.clear(); rememberCollapse(); applyCollapse();
};
document.querySelector('#collapse').onclick=()=>{
  document.querySelectorAll('.pair-node').forEach(n=>{ if(+n.dataset.level>0) collapsed.add(n.dataset.key); });
  rememberCollapse(); applyCollapse();
};

const search=document.querySelector('#search');
search.addEventListener('input',()=>{
  if(overview){renderOverview();return;}
  const q=search.value.trim().toLowerCase();
  document.querySelectorAll('.pair-node').forEach(n=>n.classList.remove('hidden-search'));
  if(!q){ applyCollapse(); return; }
  document.querySelectorAll('.pair-node').forEach(n=>{
    const project=n.querySelector(':scope > .pair-row .inline-project-title')?.value.toLowerCase() || '';
    const own=n.dataset.search.includes(q) || project.includes(q);
    const child=[...n.querySelectorAll('.pair-node')].some(x=>x.dataset.search.includes(q) || (x.querySelector(':scope > .pair-row .inline-project-title')?.value.toLowerCase()||'').includes(q));
    if(!own&&!child)n.classList.add('hidden-search');
    else n.classList.remove('collapsed');
  });
});

// Print-only presentation: never changes SQLite or saved collapse preferences.
(() => {
 const dialog=document.querySelector('#print-dialog');
 const form=document.querySelector('#print-options');
 document.querySelector('#print-open').addEventListener('click',()=>dialog.showModal());
 document.querySelector('#print-close').addEventListener('click',()=>dialog.close());
 document.querySelector('#print-cancel').addEventListener('click',()=>dialog.close());
 // Both print and image export read the exact same form settings.
 function selection(opts){
   const nodes=[...document.querySelectorAll('.pair-node')];
   const filter=opts.get('filter'),levels=Number(opts.get('levels'));
   const direct=n=>filter==='all'||(filter==='date'&&n.dataset.hasDate==='1')||(filter==='project'&&n.querySelector(':scope > .pair-row .inline-project-title')?.value.trim())||(filter==='content'&&(n.dataset.hasDate==='1'||n.querySelector(':scope > .pair-row .inline-project-title')?.value.trim()));
   const matching=new Set(nodes.filter(n=>Number(n.dataset.level)<levels&&direct(n)));
   const visible=new Set(matching);
   for(const n of matching){let parent=n.parentElement?.closest('.pair-node');while(parent){visible.add(parent);parent=parent.parentElement?.closest('.pair-node')}}
   return {nodes,matching,visible,levels};
 }
 function roundedRect(ctx,x,y,w,h,r){ctx.beginPath();ctx.roundRect(x,y,w,h,Math.min(r,h/2,w/2))}
 function printCanvas(canvas){
   const url=canvas.toDataURL('image/png');
   const frame=document.createElement('iframe');frame.style.cssText='position:fixed;width:0;height:0;border:0;opacity:0';document.body.appendChild(frame);
   const doc=frame.contentDocument;
   doc.open();doc.write('<!doctype html><html><head><title>Mapa curricular</title><style>@page{size:auto;margin:8mm}html,body{margin:0;padding:0}img{display:block;width:100%;height:auto;page-break-inside:auto;-webkit-print-color-adjust:exact;print-color-adjust:exact}</style></head><body><img id="page" alt="Mapa curricular"></body></html>');doc.close();
   const img=doc.querySelector('#page');img.onload=()=>{frame.contentWindow.focus();frame.contentWindow.print();setTimeout(()=>frame.remove(),120000)};img.src=url;
 }
 function exportImage(format, forPrint=false){
   const opts=new FormData(form);
   const {nodes,matching,visible,levels}=selection(opts);
   const columns=opts.get('columns');
   const showDate=columns!=='folders-projects',showProject=columns!=='folders-dates';
   const mono=opts.get('color')==='mono',compact=opts.get('density')==='compact';
   const landscape=opts.get('orientation')!=='portrait';
   const width=landscape?1800:1200;
   const margin=landscape?48:36;
   const contentWidth=width-2*margin;
   const dateWidth=showDate?(landscape?245:185):0;
   const projectWidth=showProject?(showDate?contentWidth*.37:contentWidth*.45):0;
   const folderWidth=contentWidth-dateWidth-projectWidth;
   const font=compact?17:21, lineHeight=font*1.32;
   const rowPad=compact?9:15;
   const measure=document.createElement('canvas').getContext('2d');
   measure.font=`${font}px Arial, sans-serif`;
   function wrap(value,maxWidth){
     const words=String(value||'—').split(/\s+/),lines=[];let line='';
     for(const word of words){
       if(measure.measureText(word).width>maxWidth){
         if(line){lines.push(line);line=''}
         let part='';for(const char of word){if(measure.measureText(part+char).width>maxWidth&&part){lines.push(part);part=''}part+=char}line=part;
       }else if(line&&measure.measureText(line+' '+word).width>maxWidth){lines.push(line);line=word}
       else line+=(line?' ':'')+word;
     }
     if(line)lines.push(line);return lines.length?lines:['—'];
   }
   const rows=[];
   for(const n of nodes){
     const level=Number(n.dataset.level);
     if(level>=levels||!visible.has(n))continue;
     if(!opts.has('expand')){
       let ancestor=n.parentElement?.closest('.pair-node'),hidden=false;
       while(ancestor){if(ancestor.classList.contains('collapsed')){hidden=true;break}ancestor=ancestor.parentElement?.closest('.pair-node')}
       if(hidden)continue;
     }
     const title=n.querySelector(':scope > .pair-row .folder-link')?.textContent?.trim()||n.querySelector(':scope > .pair-row .cell-copy strong')?.textContent?.trim()||'';
     const date=n.querySelector(':scope > .pair-row .date-cell')?.textContent?.trim()||'—';
     const project=exportActivity(n);
     const indent=level*(compact?19:27);
     const folderLines=wrap(title,folderWidth-indent-28);
     const projectLines=showProject?wrap(project,projectWidth-24):[];
     const lines=Math.max(folderLines.length,projectLines.length,1);
     const height=Math.max(compact?36:52,lines*lineHeight+rowPad*2);
     const hue=getComputedStyle(n).getPropertyValue('--hue').trim()||'0';
     rows.push({level,indent,folderLines,projectLines,date,height,hue,context:!matching.has(n)});
   }
   const heading=opts.has('title')?105:22;
   const headerHeight=50;
   const logicalHeight=heading+headerHeight+rows.reduce((a,r)=>a+r.height+(compact?3:6),0)+margin;
   // Stay within practical browser canvas limits, while keeping the full export.
   const scale=Math.min(1.5,16384/Math.max(width,logicalHeight),Math.sqrt(26000000/(width*logicalHeight)));
   if(!Number.isFinite(scale)||scale<=0)throw new Error('Dimensiones de imagen no válidas');
   const canvas=document.createElement('canvas');canvas.width=Math.max(1,Math.floor(width*scale));canvas.height=Math.max(1,Math.floor(logicalHeight*scale));
   const ctx=canvas.getContext('2d');if(!ctx)throw new Error('Canvas no disponible');
   ctx.scale(scale,scale);ctx.fillStyle='#ffffff';ctx.fillRect(0,0,width,logicalHeight);
   let y=margin;
   ctx.textBaseline='middle';
   if(opts.has('title')){
     ctx.fillStyle='#17202b';ctx.font='bold 32px Arial, sans-serif';ctx.fillText(`Currículo ↔ ${kindLabel()} · Evaluaciones ${[...evaluation].join(", ")||"Todas"}`,margin,y+20);
     ctx.fillStyle='#66717e';ctx.font='17px Arial, sans-serif';ctx.fillText('Generado el '+new Date().toLocaleString('es-ES'),margin,y+57);y+=105;
   }else y+=22;
   ctx.fillStyle='#eef0f3';ctx.fillRect(margin,y,contentWidth,headerHeight);
   ctx.font='bold 15px Arial, sans-serif';ctx.fillStyle='#34404d';
   ctx.fillText('CARPETAS · SUBCARPETAS · CONTENIDOS',margin+12,y+headerHeight/2);
   if(showDate)ctx.fillText('ÚLTIMA MODIFICACIÓN',margin+folderWidth+12,y+headerHeight/2);
   if(showProject)ctx.fillText(kindLabel().toUpperCase()+' ASOCIADOS',margin+folderWidth+dateWidth+12,y+headerHeight/2);
   y+=headerHeight+8;
   // Paint the nested coloured containers first, from outermost to innermost.
   // Each ancestor encloses its complete visible descendant range, just as
   // .pair-node > .pair-children does in the live document.
   const gap=compact?3:6;
   const positions=[];
   let cursor=y;
   for(const r of rows){positions.push(cursor);cursor+=r.height+gap}
   for(let i=0;i<rows.length;i++){
     const r=rows[i];
     let end=i;
     while(end+1<rows.length && rows[end+1].level>r.level)end++;
     const inset=r.level*(compact?7:11);
     const x=margin+inset;
     const w=contentWidth-inset*2;
     const top=positions[i]-(compact?2:5);
     const bottom=positions[end]+rows[end].height+(compact?2:5);
     ctx.fillStyle=mono?'#f7f7f7':`hsl(${r.hue} ${Math.max(42,64-r.level*3)}% ${Math.min(92,78+r.level*3)}%)`;
     roundedRect(ctx,x,top,w,bottom-top,compact?12:22);ctx.fill();
     if(mono){ctx.strokeStyle='#d5d5d5';ctx.lineWidth=1;roundedRect(ctx,x+.5,top+.5,w-1,bottom-top-1,compact?12:22);ctx.stroke()}
   }
   for(let i=0;i<rows.length;i++){
     const r=rows[i];
     y=positions[i];
     const x=margin+r.level*(compact?7:11);
     const w=contentWidth-r.level*(compact?7:11)*2;
     const bg=mono?'#ffffff':`hsl(${r.hue} 58% ${Math.max(55,Math.min(88,65+r.level*3))}%)`;
     ctx.fillStyle=bg;roundedRect(ctx,x,y,w,r.height,compact?10:20);ctx.fill();
     if(mono){ctx.strokeStyle='#d3d6dc';roundedRect(ctx,x+.5,y+.5,w-1,r.height-1,compact?10:20);ctx.stroke()}
     ctx.strokeStyle=mono?'#ddd':'rgba(20,30,40,.12)';
     if(showDate){ctx.beginPath();ctx.moveTo(x+folderWidth,y);ctx.lineTo(x+folderWidth,y+r.height);ctx.stroke()}
     if(showProject){ctx.beginPath();ctx.moveTo(x+folderWidth+dateWidth,y);ctx.lineTo(x+folderWidth+dateWidth,y+r.height);ctx.stroke()}
     ctx.font=`${r.level===0?'bold ':''}${font}px Arial, sans-serif`;
     ctx.fillStyle=r.context?'#777':'#17202b';
     const textY=y+(r.height-r.folderLines.length*lineHeight)/2+lineHeight/2;
     r.folderLines.forEach((line,i)=>ctx.fillText(line,x+12+r.indent,textY+i*lineHeight));
     if(showDate){ctx.font=`${font-2}px Arial, sans-serif`;ctx.fillText(r.date,x+folderWidth+12,y+r.height/2)}
     if(showProject){ctx.font=`${font}px Arial, sans-serif`;const py=y+(r.height-r.projectLines.length*lineHeight)/2+lineHeight/2;r.projectLines.forEach((line,i)=>ctx.fillText(line,x+folderWidth+dateWidth+12,py+i*lineHeight))}
     y+=r.height+(compact?3:6);
   }
   if(forPrint){printCanvas(canvas);return}
   canvas.toBlob(blob=>{
     if(!blob){alert('No se pudo generar la imagen. Prueba con menos niveles.');return}
     const url=URL.createObjectURL(blob),a=document.createElement('a');
     a.href=url;a.download=`mapa-curricular-${new Date().toISOString().slice(0,10)}.${format==='jpeg'?'jpg':'png'}`;
     document.body.appendChild(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),60000);
   },'image/'+format,format==='jpeg'?.92:undefined);
 }
 document.querySelector('#export-png').addEventListener('click',()=>{try{document.body.classList.contains('mindmap-mode')?exportMindmap('png'):exportImage('png')}catch(e){alert('Error al exportar PNG: '+e.message)}});
 document.querySelector('#export-jpg').addEventListener('click',()=>{try{document.body.classList.contains('mindmap-mode')?exportMindmap('jpeg'):exportImage('jpeg')}catch(e){alert('Error al exportar JPG: '+e.message)}});
 form.addEventListener('submit',e=>{e.preventDefault();dialog.close();try{if(document.body.classList.contains('mindmap-mode')){exportMindmap('print')}else{exportImage('png',true)}}catch(err){alert('Error al imprimir: '+err.message)}});
})();

// Mindmap mode: a read-only visualization of the existing DOM and project inputs.
(() => {
 const map=document.querySelector('#map'),panel=document.querySelector('#mindmap-view');
 const modeButton=document.querySelector('#mindmap-toggle');
 const ns='http://www.w3.org/2000/svg';
 const svg=document.createElementNS(ns,'svg');svg.setAttribute('xmlns',ns);svg.setAttribute('role','img');svg.setAttribute('aria-label','Mapa mental de unidades y proyectos');panel.appendChild(svg);
 let currentSvg='';
 const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&apos;'}[c]));
 const opts=()=>new FormData(document.querySelector('#print-options'));
 function build(){
  const o=opts(),nodes=[...map.querySelectorAll('.pair-node')],max=+o.get('levels'),filter=o.get('filter');
  const direct=n=>filter==='all'||(filter==='date'&&n.dataset.hasDate==='1')||(filter==='project'&&n.querySelector(':scope > .pair-row .inline-project-title')?.value.trim())||(filter==='content'&&(n.dataset.hasDate==='1'||n.querySelector(':scope > .pair-row .inline-project-title')?.value.trim()));
  const matches=new Set(nodes.filter(n=>+n.dataset.level<max&&direct(n))),visible=new Set(matches);
  for(const n of matches){let p=n.parentElement?.closest('.pair-node');while(p){visible.add(p);p=p.parentElement?.closest('.pair-node')}}
  const kept=nodes.filter(n=>visible.has(n)&&+n.dataset.level<max).filter(n=>{if(o.has('expand'))return true;let p=n.parentElement?.closest('.pair-node');while(p){if(p.classList.contains('collapsed'))return false;p=p.parentElement?.closest('.pair-node')}return true});
  const compact=o.get('density')==='compact',mono=o.get('color')==='mono',showDate=o.get('columns')!=='folders-projects',showProject=o.get('columns')!=='folders-dates';
  const rowH=compact?66:94, gap=compact?13:22,boxW=compact?240:290,stepX=compact?330:400,pad=50;
  const yMap=new Map(),children=new Map(),roots=[];
  for(const n of kept){let parent=n.parentElement?.closest('.pair-node');if(!kept.includes(parent))parent=null;if(parent){if(!children.has(parent))children.set(parent,[]);children.get(parent).push(n)}else roots.push(n)}
  let leaf=0;
  function layout(n){const kids=children.get(n)||[];if(!kids.length){yMap.set(n,pad+leaf++*(rowH+gap)+rowH/2)}else{kids.forEach(layout);yMap.set(n,(yMap.get(kids[0])+yMap.get(kids[kids.length-1]))/2)}}
  roots.forEach(layout);
  const maxLevel=Math.max(0,...kept.map(n=>+n.dataset.level));const width=pad*2+(maxLevel+1)*stepX;const height=Math.max(260,pad*2+leaf*(rowH+gap));
  const parts=[`<svg xmlns="${ns}" viewBox="0 0 ${width} ${height}" width="${width}" height="${height}"><rect width="100%" height="100%" fill="white"/>`];
  for(const [parent,kids] of children){const x1=pad+(+parent.dataset.level)*stepX+boxW,y1=yMap.get(parent);for(const kid of kids){const x2=pad+(+kid.dataset.level)*stepX,y2=yMap.get(kid);parts.push(`<path d="M ${x1} ${y1} C ${x1+65} ${y1},${x2-65} ${y2},${x2} ${y2}" stroke="${mono?'#999':'#9ca3af'}" stroke-width="2.5" fill="none"/>`)}}
  for(const n of kept){const level=+n.dataset.level,x=pad+level*stepX,y=yMap.get(n)-rowH/2;
   const title=n.querySelector(':scope > .pair-row .folder-link')?.textContent?.trim()||n.querySelector(':scope > .pair-row .cell-copy strong')?.textContent?.trim()||'';
   const date=n.querySelector(':scope > .pair-row .date-cell')?.textContent?.trim()||'—',project=exportActivity(n,true);
   const hue=getComputedStyle(n).getPropertyValue('--hue').trim()||'0';const bg=mono?'#fff':`hsl(${hue} 58% ${Math.min(90,78+level*3)}%)`;
   const maxChars=compact?30:36;const shorten=t=>t.length>maxChars?t.slice(0,maxChars-1)+'…':t;
   parts.push(`<g><rect x="${x}" y="${y}" width="${boxW}" height="${rowH}" rx="19" fill="${bg}" stroke="${mono?'#aaa':'rgba(30,40,50,.16)'}" stroke-width="1.5"/><text x="${x+16}" y="${y+24}" font-family="Arial,sans-serif" font-size="${compact?15:17}" font-weight="bold" fill="#17202b">${esc(shorten(title))}</text>`);
   let dy=compact?44:48;
   if(showDate){parts.push(`<text x="${x+16}" y="${y+dy}" font-family="Arial,sans-serif" font-size="12" fill="#536171">${esc(date)}</text>`);dy+=17}
   if(showProject&&project){parts.push(`<text x="${x+16}" y="${y+dy}" font-family="Arial,sans-serif" font-size="12" fill="#293b4b">${esc(shorten(project))}</text>`)}
   parts.push('</g>');
  }
  parts.push('</svg>');currentSvg=parts.join('');panel.querySelector('svg').outerHTML=currentSvg;
  // The SVG node is replaced on every redraw, so query it again next time.
  return {svg:panel.querySelector('svg'),width,height};
 }
 function redraw(){if(document.body.classList.contains('mindmap-mode'))build()}
 modeButton.addEventListener('click',()=>{const enabled=document.body.classList.toggle('mindmap-mode');modeButton.textContent=enabled?'Vista columnas':'Mapa mental';modeButton.setAttribute('aria-pressed',String(enabled));if(enabled)build()});
 document.querySelector('#print-options').addEventListener('change',redraw);
 document.querySelector('#search').addEventListener('input',redraw);
 document.querySelector('#expand').addEventListener('click',()=>setTimeout(redraw,0));
 document.querySelector('#collapse').addEventListener('click',()=>setTimeout(redraw,0));
 map.addEventListener('input',redraw); window.redrawMindmap=redraw;
 window.exportMindmap=function(format){
  const {width,height}=build();const source=new Blob([currentSvg],{type:'image/svg+xml;charset=utf-8'}),url=URL.createObjectURL(source),img=new Image();
  img.onload=()=>{URL.revokeObjectURL(url);const scale=Math.min(2,16384/Math.max(width,height),Math.sqrt(26000000/(width*height)));const canvas=document.createElement('canvas');canvas.width=Math.max(1,Math.round(width*scale));canvas.height=Math.max(1,Math.round(height*scale));const ctx=canvas.getContext('2d');ctx.fillStyle='#fff';ctx.fillRect(0,0,canvas.width,canvas.height);ctx.drawImage(img,0,0,canvas.width,canvas.height);
   if(format==='print'){const frame=document.createElement('iframe');frame.style.display='none';document.body.appendChild(frame);const doc=frame.contentDocument;doc.open();doc.write('<!doctype html><html><head><style>@page{size:auto;margin:8mm}body{margin:0}img{width:100%;height:auto}</style></head><body><img id="output"></body></html>');doc.close();const output=doc.querySelector('img');output.onload=()=>{frame.contentWindow.focus();frame.contentWindow.print();setTimeout(()=>frame.remove(),120000)};output.src=canvas.toDataURL('image/png');return}
   canvas.toBlob(blob=>{if(!blob)return alert('No se pudo exportar el mapa mental');const link=document.createElement('a'),u=URL.createObjectURL(blob);link.href=u;link.download=`mapa-mental-${new Date().toISOString().slice(0,10)}.${format==='jpeg'?'jpg':'png'}`;link.click();setTimeout(()=>URL.revokeObjectURL(u),60000)},'image/'+format,.92);
  };img.onerror=()=>{URL.revokeObjectURL(url);alert('No se pudo renderizar el mapa mental')};img.src=url;
 };
})();

applyView=()=>{applyCollapse();search.dispatchEvent(new Event('input'));window.redrawMindmap?.()};
}
boot();
