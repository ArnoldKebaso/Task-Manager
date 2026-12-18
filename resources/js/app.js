import './task-sortable';

const projectPicker = document.querySelector('[data-project-picker]');
projectPicker?.addEventListener('change', () => projectPicker.form.requestSubmit());

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm('Delete this task?')) {
            event.preventDefault();
        }
    });
});
