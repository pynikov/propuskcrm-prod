(() => {
  'use strict';
  document.querySelectorAll('[data-number-editable]').forEach(body => {
    const numberRows = () => [...body.children].forEach((row, index) => {
      const cell = row.querySelector('[data-editable-row-number]');
      if (cell && cell.textContent !== String(index + 1)) cell.textContent = String(index + 1);
    });
    numberRows();
    new MutationObserver(numberRows).observe(body, {childList:true});
  });
})();
