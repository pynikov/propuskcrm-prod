(() => {
  'use strict';

  const storageChoices = document.querySelectorAll('input[name="storage_mode"]');
  const storagePath = document.getElementById('storage-dir');
  const storagePanel = document.querySelector('[data-storage-external]');
  const syncStorageChoice = () => {
    const selected = document.querySelector('input[name="storage_mode"]:checked');
    const external = selected && selected.value === 'external';
    if (storagePanel) storagePanel.hidden = !external;
    if (storagePath) { storagePath.disabled = !external; storagePath.required = Boolean(external); }
    if (external) {
      const advanced = document.querySelector('.storage-advanced');
      if (advanced) advanced.open = true;
    }
  };
  if (storageChoices.length) {
    storageChoices.forEach((choice) => choice.addEventListener('change', syncStorageChoice));
    syncStorageChoice();
    window.addEventListener('pageshow', syncStorageChoice);
  }

  const passwordButtons = document.querySelectorAll('[data-toggle-password]');
  passwordButtons.forEach((button) => {
    const field = document.getElementById(button.dataset.togglePassword);
    if (!(field instanceof HTMLInputElement)) return;
    const originalLabel = button.getAttribute('aria-label') || 'Показать пароль';
    button.addEventListener('click', () => {
      const reveal = field.type === 'password';
      field.type = reveal ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(reveal));
      button.setAttribute('aria-label', reveal ? originalLabel.replace('Показать', 'Скрыть') : originalLabel);
      button.textContent = reveal ? 'Скрыть' : 'Показать';
    });
  });

  document.querySelectorAll('[data-copy-target]').forEach((button) => {
    button.addEventListener('click', async () => {
      const target = document.getElementById(button.dataset.copyTarget);
      if (!target) return;
      const text = target instanceof HTMLInputElement || target instanceof HTMLTextAreaElement
        ? target.value : target.textContent || '';
      const container = button.closest('.copy-row, .key-value');
      const status = container ? container.querySelector('.copy-status') : null;
      try {
        if (!navigator.clipboard || !window.isSecureContext) throw new Error('Clipboard unavailable');
        await navigator.clipboard.writeText(text);
        if (status) status.textContent = 'Скопировано';
      } catch (_) {
        if (target instanceof HTMLInputElement || target instanceof HTMLTextAreaElement) {
          target.focus();
          target.select();
        } else {
          const range = document.createRange();
          range.selectNodeContents(target);
          const selection = window.getSelection();
          if (selection) {
            selection.removeAllRanges();
            selection.addRange(range);
          }
        }
        if (status) status.textContent = 'Текст выделен. Скопируйте его вручную.';
      }
    });
  });

  const adminForm = document.querySelector('[data-admin-form]');
  if (adminForm) {
    const password = adminForm.querySelector('[name="admin_password"]');
    const confirmation = adminForm.querySelector('[name="admin_password_confirm"]');
    const validatePasswords = () => {
      if (!(password instanceof HTMLInputElement) || !(confirmation instanceof HTMLInputElement)) return;
      const tooLong = typeof TextEncoder === 'function' && new TextEncoder().encode(password.value).length > 72;
      const tooShort = password.value !== '' && Array.from(password.value).length < 12;
      password.setCustomValidity(tooLong ? 'Пароль должен занимать не более 72 байт UTF-8. Сократите его.' : (tooShort ? 'Пароль должен содержать не менее 12 символов.' : ''));
      confirmation.setCustomValidity(confirmation.value && confirmation.value !== password.value ? 'Пароли не совпадают. Повторите пароль.' : '');
    };
    adminForm.addEventListener('input', validatePasswords);
    validatePasswords();
  }

  const installForm = document.querySelector('[data-install-form]');
  if (installForm) {
    let submitting = false;
    const button = installForm.querySelector('[data-install-button]');
    const status = installForm.querySelector('[data-install-status]');
    const label = button ? button.querySelector('[data-button-label]') : null;
    const reset = () => {
      submitting = false;
      installForm.removeAttribute('aria-busy');
      if (button) button.removeAttribute('aria-disabled');
      if (label) label.textContent = 'Установить PropuskCRM';
      if (status) status.textContent = '';
    };
    installForm.addEventListener('submit', (event) => {
      if (submitting) {
        event.preventDefault();
        return;
      }
      submitting = true;
      installForm.setAttribute('aria-busy', 'true');
      if (button) button.setAttribute('aria-disabled', 'true');
      if (label) label.textContent = 'Устанавливаем…';
      if (status) status.textContent = 'Установка выполняется. Дождитесь результата и не закрывайте страницу.';
      // Сохраняем передаваемые поля формы, включая действие и нажатую кнопку.
      // Отключённые элементы браузер не включит в отправляемые данные.
    });
    if (button) button.addEventListener('click', (event) => {
      if (submitting) event.preventDefault();
    });
    document.querySelectorAll('button[form="back-to-administrator"]').forEach((backButton) => {
      backButton.addEventListener('click', (event) => {
        if (submitting) event.preventDefault();
      });
    });
    window.addEventListener('pageshow', reset);
  }

  // Снова скрываем пароли после восстановления страницы из кеша переходов назад и вперёд.
  window.addEventListener('pageshow', (event) => {
    passwordButtons.forEach((button) => {
      const field = document.getElementById(button.dataset.togglePassword);
      if (!(field instanceof HTMLInputElement)) return;
      if (button.getAttribute('aria-pressed') === 'true') button.click();
      if (event.persisted && !field.readOnly) {
        field.value = '';
        field.setCustomValidity('');
      }
    });
  });

  const errorSummary = document.getElementById('installer-errors');
  if (errorSummary) errorSummary.focus();
})();
