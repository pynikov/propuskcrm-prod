(() => {
  'use strict';
  const results=document.getElementById('kpp-results');
  const form=document.getElementById('kpp-filters');
  const button=document.getElementById('kpp-refresh');
  const status=document.getElementById('kpp-refresh-status');
  const updated=document.getElementById('kpp-last-updated');
  if(!results||!form||!button||!status||!updated)return;
  const interval=30000;
  const signature=()=>new URLSearchParams(new FormData(form)).toString();
  const appliedFilters=signature();
  let inFlight=false,stopped=false,timer;
  const setStatus=(message,error=false)=>{
    status.textContent=message;
    status.classList.toggle('text-danger',error);
    status.classList.toggle('text-muted',!error);
  };
  function pauseReason() {
    if(document.hidden)return 'Обновление приостановлено в неактивной вкладке';
    if(signature()!==appliedFilters)return 'Примените изменённые фильтры кнопкой «Найти»';
    if(document.querySelector('.modal.show,dialog[open]'))return 'Обновление приостановлено, пока открыто окно';
    const selection=window.getSelection();
    if(results.contains(document.activeElement)||(selection&&!selection.isCollapsed&&results.contains(selection.anchorNode))) {
      return 'Обновление приостановлено, пока вы работаете со списком';
    }
    return '';
  }
  function schedule() {
    clearTimeout(timer);
    if(!stopped)timer=setTimeout(()=>refresh(false),interval);
  }
  async function refresh(manual) {
    if(stopped||inFlight)return;
    const reason=pauseReason();
    if(reason){setStatus(reason);schedule();return;}
    if(!manual&&results.matches(':hover')){
      setStatus('Обновление приостановлено, пока указатель находится в списке');schedule();return;
    }
    const controller=new AbortController();
    const timeout=setTimeout(()=>controller.abort(),12000);
    inFlight=true;button.disabled=true;setStatus('Обновляем список…');
    try {
      const response=await fetch(window.location.href,{
        credentials:'same-origin',cache:'no-store',signal:controller.signal,
        headers:{'Accept':'text/html','X-Requested-With':'XMLHttpRequest','X-Propusk-Background':'1'}
      });
      const endedSession=response.status===401||response.status===403||new URL(response.url).pathname==='/login';
      if(endedSession){
        results.replaceChildren();stopped=true;
        setStatus('Сессия или доступ завершены. Войдите в систему заново.',true);return;
      }
      if(!response.ok||!response.headers.get('Content-Type')?.includes('text/html'))throw new Error('refresh_failed');
      const page=new DOMParser().parseFromString(await response.text(),'text/html');
      const fresh=page.getElementById('kpp-results');
      if(!fresh)throw new Error('refresh_failed');
      // Во время GET-запроса пользователь может начать редактирование или открыть диалог.
      const changed=pauseReason();
      if(changed){setStatus(changed);return;}
      results.replaceChildren(...[...fresh.childNodes].map(node=>document.importNode(node,true)));
      const now=new Date();
      updated.dateTime=now.toISOString();
      updated.textContent='Проверено '+now.toLocaleTimeString('ru-RU');
      setStatus('Список обновлён. Автообновление каждые 30 секунд');
    } catch(error) {
      setStatus('Не удалось обновить список. Последние данные сохранены; повтор через 30 секунд.',true);
    } finally {
      clearTimeout(timeout);inFlight=false;button.disabled=stopped;schedule();
    }
  }
  button.addEventListener('click',()=>refresh(true));
  form.addEventListener('input',()=>{if(signature()!==appliedFilters)setStatus('Примените изменённые фильтры кнопкой «Найти»');});
  document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh(false);});
  window.addEventListener('pagehide',()=>{stopped=true;clearTimeout(timer);});
  window.addEventListener('pageshow',event=>{
    if(event.persisted){stopped=false;button.disabled=false;schedule();refresh(false);}
  });
  schedule();
})();
