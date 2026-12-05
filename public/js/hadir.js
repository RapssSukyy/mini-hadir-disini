const confirmation = document.querySelector('#member-confirm');

if (confirmation && typeof confirmation.showModal === 'function') {
    const confirmName = confirmation.querySelector('[data-confirm-name]');
    const confirmDelete = confirmation.querySelector('#confirm-delete');

    for (const button of document.querySelectorAll('[data-confirm-member]')) {
        button.hidden = false;
        button.addEventListener('click', () => {
            confirmName.textContent = button.dataset.confirmMember;
            confirmDelete.setAttribute('form', button.form.id);
            confirmation.showModal();
        });
    }
}

const announcements = document.createElement('div');
announcements.className = 'sr-only';
announcements.setAttribute('role', 'status');
document.body.append(announcements);

const pendingButtons = new Map();

document.addEventListener('submit', (event) => {
    const form = event.target;
    const button = event.submitter;

    if (form.getAttribute('aria-busy') === 'true') {
        event.preventDefault();
        return;
    }

    if (event.defaultPrevented || !button?.dataset.pending) {
        return;
    }

    pendingButtons.set(button, { children: [...button.childNodes], form });
    const indicator = document.createElement('span');
    indicator.className = 'pending-indicator';
    indicator.setAttribute('aria-hidden', 'true');

    button.replaceChildren(indicator, button.dataset.pending);
    button.disabled = true;
    form.setAttribute('aria-busy', 'true');
    announcements.textContent = button.dataset.pending;
});

window.addEventListener('pageshow', () => {
    for (const [button, { children, form }] of pendingButtons) {
        button.replaceChildren(...children);
        button.disabled = false;
        form.removeAttribute('aria-busy');
    }

    pendingButtons.clear();
    announcements.textContent = '';
});
