(() => {
  'use strict';
  const companyChoice=document.getElementById('demo-company-choice');
  companyChoice?.addEventListener('change',()=>{
    document.querySelectorAll('[data-demo-company]').forEach(form=>{
      form.hidden=form.dataset.demoCompany!==companyChoice.value;
    });
  });
  if(document.body.dataset.demoReadonly!=='true')return;
  const allowed=new Set(['/login','/logout','/errors/client']);
  const message='Демоверсия доступна только для просмотра. Данные не сохраняются.';
  let loginPending=false;
  const isLoginForm=form=>
    (form.getAttribute('method')||'get').toLowerCase()==='post'
    &&new URL(form.getAttribute('action')||location.href,location.href).pathname==='/login';
  function announceLogin(message) {
    let note=document.getElementById('demo-login-status');
    if(!note) {
      note=document.createElement('p');note.id='demo-login-status';note.className='demo-form-notice';
      note.setAttribute('role','status');note.setAttribute('aria-live','polite');
      (document.querySelector('.demo-accounts')||document.querySelector('.login-panel'))?.append(note);
    }
    note.textContent=message;
  }
  const blockedForm=form=>{
    const method=(form.getAttribute('method')||'get').toLowerCase();
    const action=new URL(form.getAttribute('action')||location.href,location.href).pathname;
    return method!=='get'&&!allowed.has(action);
  };
  function freeze(root=document) {
    const forms=[...(root.matches?.('form')?[root]:[]),...root.querySelectorAll('form')];
    forms.forEach(form=>{
      if(!blockedForm(form))return;
      form.dataset.demoBlocked='true';
      form.querySelectorAll('button:not([type="button"]):not([type="reset"]),input[type="submit"]').forEach(button=>{
        button.disabled=true;button.dataset.demoBlocked='true';button.title=message;
        button.setAttribute('aria-describedby','demo-readonly-notice');
      });
      if(form.querySelector('input:not([type="hidden"]),select,textarea')&&!form.querySelector('.demo-form-notice')) {
        const note=document.createElement('p');note.className='demo-form-notice';note.textContent=message;note.setAttribute('role','note');form.append(note);
      }
    });
    const links=[...(root.matches?.('a[href]')?[root]:[]),...root.querySelectorAll('a[href]')];
    links.forEach(link=>{
      if(new URL(link.getAttribute('href'),location.href).pathname!=='/requests/copy')return;
      link.dataset.demoBlocked='true';link.setAttribute('aria-disabled','true');link.setAttribute('tabindex','-1');
      link.title=message;link.setAttribute('aria-describedby','demo-readonly-notice');
    });
  }
  document.addEventListener('submit',event=>{
    if(isLoginForm(event.target)) {
      if(loginPending){event.preventDefault();event.stopImmediatePropagation();return;}
      if(event.defaultPrevented)return;
      loginPending=true;
      document.querySelectorAll('form').forEach(form=>{
        if(!isLoginForm(form))return;
        form.querySelectorAll('button:not([type="button"]):not([type="reset"]),input[type="submit"]').forEach(button=>{
          // Keep controls enabled so native submission retains the original submitter and all fields.
          button.dataset.demoLoginPending='true';button.setAttribute('aria-disabled','true');
        });
      });
      announceLogin('Входим в кабинет…');return;
    }
    if(!blockedForm(event.target))return;
    event.preventDefault();event.stopImmediatePropagation();
  },true);
  document.addEventListener('click',event=>{
    const loginButton=event.target.closest('button,input[type="submit"]');
    if(loginPending&&loginButton?.form&&isLoginForm(loginButton.form)) {
      event.preventDefault();event.stopImmediatePropagation();return;
    }
    if(!event.target.closest('a[data-demo-blocked="true"]'))return;
    event.preventDefault();event.stopImmediatePropagation();
  },true);
  window.addEventListener('pageshow',event=>{
    if(!event.persisted)return;
    loginPending=false;
    document.querySelectorAll('[data-demo-login-pending="true"]').forEach(button=>{
      delete button.dataset.demoLoginPending;button.removeAttribute('aria-disabled');
    });
    const note=document.getElementById('demo-login-status');if(note)note.textContent='';
  });
  freeze();
  new MutationObserver(records=>records.forEach(record=>record.addedNodes.forEach(node=>{
    if(node.nodeType===Node.ELEMENT_NODE)freeze(node);
  }))).observe(document.body,{childList:true,subtree:true});
})();
