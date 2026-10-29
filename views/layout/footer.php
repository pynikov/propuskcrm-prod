  </div><!-- content-area -->
  <div class="public-attribution-container"><?php if(function_exists('attribution_html')) echo attribution_html('footer'); ?></div>
</div><!-- main-content -->
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="/assets/js/table-controls.js" defer></script>
<script>
setTimeout(()=>{ document.querySelectorAll('.alert-auto-hide').forEach(el=>{ bootstrap.Alert.getOrCreateInstance(el).close(); }); }, 4000);
document.querySelectorAll('[data-confirm]').forEach(btn=>{ btn.addEventListener('click',e=>{ if(!confirm(btn.dataset.confirm)) e.preventDefault(); }); });
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');
function setSidebar(open) {
  if (!sidebar) return;
  const wasOpen=sidebar.classList.contains('show');
  sidebar.classList.toggle('show', open);
  sidebarToggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
  sidebarToggle?.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
  const isMobile=window.innerWidth<992;
  sidebar.inert=isMobile&&!open;
  sidebar.setAttribute('aria-hidden', isMobile&&!open ? 'true' : 'false');
  if(open&&isMobile) sidebar.querySelector('a')?.focus();
  if(!open&&wasOpen&&sidebar.contains(document.activeElement)) sidebarToggle?.focus();
}
sidebarToggle?.addEventListener('click', () => setSidebar(!sidebar.classList.contains('show')));
sidebarBackdrop?.addEventListener('click', () => setSidebar(false));
sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
  if (window.innerWidth < 992) setSidebar(false);
}));
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') setSidebar(false);
  if(event.key==='Tab'&&window.innerWidth<992&&sidebar?.classList.contains('show')) {
    const links=[...sidebar.querySelectorAll('a,button,[tabindex="0"]')].filter(el=>!el.disabled);
    const first=links[0],last=links[links.length-1];
    if(event.shiftKey&&document.activeElement===first){event.preventDefault();last?.focus();}
    else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first?.focus();}
  }
});
window.addEventListener('resize', () => {
  setSidebar(window.innerWidth<992&&sidebar?.classList.contains('show'));
});
setSidebar(false);

// Associate existing and dynamically added form controls without changing their values/names.
let accessibleFieldSequence=0;
function uniqueFieldId() {
  let id;
  do { id='app-field-'+(++accessibleFieldSequence); } while(document.getElementById(id));
  return id;
}
function bindControlLabels(root=document) {
  const labels=[...(root.matches?.('label')?[root]:[]),...root.querySelectorAll('label')];
  labels.forEach(label=>{
    if(label.htmlFor||label.querySelector('input,select,textarea'))return;
    const next=label.nextElementSibling;
    if(!next)return;
    const controls=next.matches('input:not([type="hidden"]),select,textarea')?[next]:[...next.querySelectorAll('input:not([type="hidden"]),select,textarea')];
    if(controls.length===1) {
      const control=controls[0];
      if(!control.id)control.id=uniqueFieldId();
      label.htmlFor=control.id;
    } else if(controls.length>1&&controls.every(el=>el.type==='radio')) {
      if(!label.id)label.id=uniqueFieldId();
      next.setAttribute('role','group');next.setAttribute('aria-labelledby',label.id);
    }
  });
  root.querySelectorAll('input:not([type="hidden"]),select,textarea').forEach(control=>{
    if(control.labels?.length||control.hasAttribute('aria-label')||control.hasAttribute('aria-labelledby'))return;
    const cell=control.closest('td');
    const heading=cell?.closest('table')?.querySelectorAll('thead th')[cell.cellIndex];
    if(heading?.textContent.trim()) {
      let name=heading.textContent.trim();
      if(cell.closest('#vehicleRows'))name+=' автомобиля '+(cell.parentElement.sectionRowIndex+1);
      control.setAttribute('aria-label',name);return;
    }
    const names={q:'Поиск',status:'Статус',source:'Источник ошибки',type:'Тип ошибки',additional_info:'Дополнительная информация'};
    if(names[control.name])control.setAttribute('aria-label',names[control.name]);
  });
  const icons=[...(root.matches?.('button,a')?[root]:[]),...root.querySelectorAll('button,a')];
  icons.forEach(control=>{
    if(control.hasAttribute('aria-label'))return;
    if(control.classList.contains('btn-close')) {
      control.setAttribute('aria-label',control.closest('.modal')?'Закрыть окно':'Закрыть уведомление');return;
    }
    if(control.textContent.trim())return;
    const action=control.getAttribute('onclick')||'';
    let name=control.getAttribute('title')||'';
    if(!name&&action.includes('window.print'))name='Печать';
    if(!name&&action.includes('removeVisitor'))name='Удалить посетителя';
    if(!name&&action.includes('removeRow'))name='Удалить автомобиль';
    if(!name&&control.querySelector('.bi-pencil,.bi-pencil-square'))name='Редактировать';
    if(!name&&control.querySelector('.bi-trash,.bi-trash3'))name='Удалить';
    if(!name&&control.querySelector('.bi-eye'))name='Просмотр';
    if(!name&&control.matches('a[href="/kpp"],a[href="/passes"],a[href="/requests"],a[href="/approvals"]'))name='К списку';
    if(name)control.setAttribute('aria-label',name);
  });
  const dialogs=[...(root.matches?.('.modal')?[root]:[]),...root.querySelectorAll('.modal')];
  dialogs.forEach(dialog=>{
    if(dialog.hasAttribute('aria-label')||dialog.hasAttribute('aria-labelledby'))return;
    const title=dialog.querySelector('.modal-title');
    if(title){if(!title.id)title.id=uniqueFieldId();dialog.setAttribute('aria-labelledby',title.id);}
  });
}
bindControlLabels();
new MutationObserver(records=>{
  records.forEach(record=>record.addedNodes.forEach(node=>{
    if(node.nodeType===Node.ELEMENT_NODE)bindControlLabels(node);
  }));
}).observe(document.body,{childList:true,subtree:true});
</script>
<?php if(isset($extraJs)) echo $extraJs; ?>
</body>
</html>
