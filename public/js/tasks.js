const form = document.querySelector('#task-form');
const title = document.querySelector('#title');
const description = document.querySelector('#description');
const list = document.querySelector('#tasks');
const statusEl = document.querySelector('#status');
const token = document.querySelector('meta[name="csrf-token"]').content;

async function loadTasks() {
    const res = await fetch('/tasks/data', {
        headers: { Accept: 'application/json' }
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const { data } = await res.json();
    list.replaceChildren();
    for (const task of data) {
        const li = document.createElement('li');
        li.className = 'py-2';
        const head = document.createElement('p');
        head.className = 'font-semibold';
        head.textContent = `${task.id}. ${task.title}`;
        li.append(head);
        if (task.description) {
            const text = document.createElement('p');
            text.className = 'text-sm text-stone-600';
            text.textContent = task.description;
            li.append(text);
        }
        list.append(li);
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    statusEl.textContent = 'Надсилання...';
    try {
        const res = await fetch('/tasks/data', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ title: title.value, description: description.value || null })
        });
        if (res.status === 422) {
            const data = await res.json();
            statusEl.textContent = data.errors?.title?.[0]
                ?? data.errors?.description?.[0]
                ?? 'Помилка валідації';
            return;
        }
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        title.value = '';
        description.value = '';
        statusEl.textContent = 'Завдання збережено';
        try {
            await loadTasks();
        } catch {
            statusEl.textContent = 'Збережено, але список не оновлено';
        }
    } catch (error) {
        statusEl.textContent = `Помилка запиту: ${error.message}`;
    } finally {
        button.disabled = false;
    }
});

loadTasks().catch(error => {
    statusEl.textContent = `Помилка завантаження: ${error.message}`;
});
