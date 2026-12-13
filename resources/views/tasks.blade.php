@extends('layouts.app')
@section('title', 'План підготовки')

@push('head')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush

@section('content')
<section class="panel">
    <div class="panel-head">
        <p class="label-mono">Адміністративна панель • Асинхронна взаємодія</p>
        <h1 class="mt-2 text-3xl font-bold">План підготовки кураторки</h1>
        <p class="mt-2 text-stone-600">Робочі завдання для підготовки навчальних потоків. Дані зберігаються в таблиці tasks.</p>
    </div>
    <div class="grid lg:grid-cols-2">
        <!-- Блок 1. XMLHttpRequest -->
        <div class="border-b border-line p-10 lg:border-r lg:border-b-0">
            <h2 class="text-lg font-bold uppercase">Блок 1. XMLHttpRequest</h2>
            <button id="xhr-button" type="button" class="btn-dark mt-4" onclick="loadXHR()">Завантажити (XHR)</button>
            <p id="xhr-status" class="mt-4 min-h-6 text-sm" role="status"></p>
            <ul id="xhr-list" class="mt-2 list-decimal space-y-1 pl-6"></ul>
        </div>

        <!-- Блок 2. Alpine.js + Fetch API -->
        <div class="p-10" x-data="taskApp()" x-init="loadTasks()">
            <h2 class="text-lg font-bold uppercase">Блок 2. Alpine.js та Fetch API</h2>
            <form class="mt-4 flex gap-2" @submit.prevent="addTask()">
                <input x-model="title" type="text" class="field mt-0" placeholder="Нове завдання">
                <button type="submit" class="btn-dark" :disabled="loading">Додати</button>
            </form>
            <button type="button" class="btn-light mt-3" @click="loadTasks()" :disabled="loading">Оновити список</button>
            <p x-show="loading" class="mt-3 text-sm text-stone-600">Завантаження…</p>
            <p x-show="error" x-text="error" class="mt-3 text-sm text-red-700" role="alert"></p>
            <ul class="mt-3 list-decimal space-y-1 pl-6">
                <template x-for="task in tasks" :key="task.id">
                    <li x-text="task.title"></li>
                </template>
            </ul>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function loadXHR() {
    const list = document.getElementById('xhr-list');
    const status = document.getElementById('xhr-status');
    status.textContent = 'Завантаження…';
    status.className = 'mt-4 min-h-6 text-sm text-stone-600';

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = () => console.log('readyState:', xhr.readyState);
    xhr.open('GET', '/tasks', true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.timeout = 5000;
    xhr.onload = () => {
        status.textContent = '';
        if (xhr.status === 200) {
            const tasks = JSON.parse(xhr.responseText);
            list.replaceChildren();
            tasks.forEach(task => {
                const li = document.createElement('li');
                li.textContent = task.title;
                list.appendChild(li);
            });
            status.textContent = `Отримано записів: ${tasks.length} (HTTP ${xhr.status})`;
        } else {
            showError(`Помилка сервера: HTTP ${xhr.status}`);
        }
    };
    xhr.onerror = () => showError('Мережева помилка: сервер недоступний');
    xhr.ontimeout = () => showError('Перевищено час очікування (5 с)');
    xhr.send();

    function showError(message) {
        status.textContent = message;
        status.className = 'mt-4 min-h-6 text-sm text-red-700';
    }
}

function taskApp() {
    return {
        tasks: [],
        title: '',
        loading: false,
        error: '',

        async loadTasks() {
            this.loading = true;
            this.error = '';
            try {
                const response = await fetch('/tasks', { headers: { 'Accept': 'application/json' } });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                this.tasks = await response.json();
            } catch (e) {
                this.error = `Не вдалося завантажити список: ${e.message}`;
            } finally {
                this.loading = false;
            }
        },

        async addTask() {
            this.loading = true;
            this.error = '';
            try {
                const response = await fetch('/tasks', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ title: this.title })
                });
                if (response.ok) {
                    const task = await response.json();
                    this.tasks.push(task);
                    this.title = '';
                } else {
                    const data = await response.json();
                    this.error = response.status === 422
                        ? data.errors.title[0]
                        : `Помилка сервера: HTTP ${response.status}`;
                }
            } catch (e) {
                this.error = 'Мережева помилка: запит не надіслано';
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
@endpush
