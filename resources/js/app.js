import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const addButton = document.querySelector('#add-step');
    const steps = document.querySelector('#steps');

    if (!addButton || !steps) return;

    addButton.addEventListener('click', () => {
        const index = steps.querySelectorAll('input').length;
        const input = document.createElement('input');
        input.name = `steps[${index}][description]`;
        input.placeholder = 'A small next step';
        input.className = 'w-full rounded-lg border px-3 py-2';
        steps.appendChild(input);
        input.focus();
    });
});
