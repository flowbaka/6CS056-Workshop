document.addEventListener('submit', event => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

const input = document.querySelector('[data-list]');
if (input) setupList(input);

function setupList(input) {
    const kind = input.dataset.list;
    const students = kind === 'student';
    const body = document.querySelector(students ? '#student-table-body' : '#course-results');
    const status = document.querySelector('#list-status');
    const previous = document.querySelector('#student-previous');
    const next = document.querySelector('#student-next');
    let page = 1;
    let last = 1;
    let timer;
    let controller;

    function buildTableRow(item) {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50';
        const fields = students ? [item.id, item.name, item.email, item.phone] : [
            item.name, item.duration + (item.duration === 1 ? ' week' : ' weeks'),
            Number(item.fee).toLocaleString('en-US', { minimumFractionDigits: 2 }),
            item.difficulty, item.is_active ? 'Active' : 'Inactive'
        ];
        for (const field of fields) {
            const cell = row.insertCell();
            cell.className = 'px-4 py-3 text-gray-700';
            cell.textContent = field;
        }

        const actions = document.querySelector('#row-actions').content.cloneNode(true);
        const url = new URL(String(item.id), input.dataset.endpoint);
        actions.querySelector('[data-view]').href = url;
        actions.querySelector('[data-edit]').href = url + '/edit';
        actions.querySelector('form').action = url;
        actions.querySelector('button').setAttribute('aria-label', 'Delete ' + kind + ' ' + item.name);

        const actionCell = row.insertCell();
        actionCell.className = 'px-4 py-3 whitespace-nowrap';
        const actionWrap = document.createElement('div');
        actionWrap.className = 'inline-flex items-center gap-2';
        actionWrap.append(actions);
        actionCell.append(actionWrap);
        return row;
    }

    function updatePagination(busy) {
        if (!students) return;
        previous.disabled = busy || page <= 1;
        next.disabled = busy || page >= last;
        document.querySelector('#student-page').textContent = 'Page ' + page + ' of ' + last;
    }

    async function load(target = 1) {
        controller?.abort();
        controller = new AbortController();
        const { signal } = controller;
        const params = new URLSearchParams({ search: input.value.trim() });
        if (students) params.set('page', target);
        updatePagination(true);
        status.textContent = 'Loading...';
        try {
            const response = await fetch(input.dataset.endpoint + '?' + params, {
                signal, headers: { Accept: 'application/json' }
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const data = await response.json();
            if (signal.aborted) return;
            const records = students ? data.students : data;
            body.replaceChildren(...records.map(buildTableRow));
            if (!records.length) {
                const cell = body.insertRow().insertCell();
                cell.colSpan = students ? 5 : 6;
                cell.className = 'px-4 py-6 text-center text-gray-500';
                cell.textContent = 'No ' + kind + 's found.';
            }
            if (students) {
                page = data.current_page;
                last = data.last_page;
            }
            status.textContent = '';
        } catch (error) {
            if (signal.aborted) return;
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.textContent = 'Retry';
            retry.className = 'ml-2 rounded-md bg-blue-600 px-2.5 py-1 text-xs font-medium text-white hover:bg-blue-700 cursor-pointer';
            retry.onclick = () => load(target);
            status.replaceChildren('Could not load ' + kind + 's. ', retry);
        } finally {
            if (!signal.aborted) updatePagination(false);
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);
        controller?.abort();
        updatePagination(true);
        timer = setTimeout(() => load(1), 300);
    });
    if (students) {
        previous.onclick = () => { if (page > 1) load(page - 1); };
        next.onclick = () => { if (page < last) load(page + 1); };
        load();
    }
}
