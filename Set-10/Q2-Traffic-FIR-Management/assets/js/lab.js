document.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) return;
    if (button.matches('[data-print]')) window.print();
    if (button.value === 'delete' && !window.confirm('Delete this record?')) event.preventDefault();
});
