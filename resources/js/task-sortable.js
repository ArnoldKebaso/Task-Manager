import Sortable from 'sortablejs';

const list = document.querySelector('[data-sortable]');

if (list && list.children.length > 1) {
    const status = document.querySelector('[data-order-status]');
    let saving = false;
    const sortable = Sortable.create(list, {
        handle: '[data-drag-handle]',
        draggable: '.task-row',
        direction: 'vertical',
        forceFallback: true,
        fallbackOnBody: true,
        fallbackTolerance: 4,
        ghostClass: 'drag-ghost',
        invertSwap: true,
        swapThreshold: 0.65,
        onEnd({ oldIndex, newIndex }) {
            if (oldIndex !== newIndex) {
                saveOrder();
            }
        },
    });
    let savedOrder = sortable.toArray();

    function showStatus(message, state = 'ready') {
        status.textContent = message;
        status.dataset.state = state;
        status.hidden = false;
    }

    async function saveOrder() {
        saving = true;
        sortable.option('disabled', true);
        showStatus('Saving order…');

        try {
            const response = await fetch(list.dataset.reorderUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ task_ids: sortable.toArray().map(Number) }),
            });

            if (response.status !== 204) {
                throw new Error('Order was not saved');
            }

            savedOrder = sortable.toArray();
            Array.from(list.children).forEach((row, index) => {
                const badge = row.querySelector('[data-priority]');
                badge.textContent = `#${index + 1}`;
                badge.setAttribute('aria-label', `Priority ${index + 1}`);
            });
            showStatus('Order saved.', 'success');
        } catch {
            const focusedHandle = list.contains(document.activeElement) ? document.activeElement : null;
            sortable.sort(savedOrder);
            focusedHandle?.focus({ preventScroll: true });
            showStatus('Could not confirm the save. Refresh and try again.', 'error');
        } finally {
            saving = false;
            sortable.option('disabled', false);
        }
    }

    list.addEventListener('keydown', (event) => {
        const handle = event.target.closest('[data-drag-handle]');
        if (!handle || !event.altKey || !['ArrowUp', 'ArrowDown'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        if (saving) {
            return;
        }

        const row = handle.closest('.task-row');
        const movingUp = event.key === 'ArrowUp';
        const sibling = movingUp ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) {
            return;
        }

        if (movingUp) {
            sibling.before(row);
        } else {
            sibling.after(row);
        }

        handle.focus({ preventScroll: true });
        saveOrder();
    });
}
