<div class="grid gap-5 md:grid-cols-[10rem_1fr]">
    <label class="block text-sm font-bold uppercase">Шифр
        <input name="code" required placeholder="Д-016" value="{{ old('code', $course->code) }}" class="field font-mono font-normal">
        @error('code') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="block text-sm font-bold uppercase">Назва
        <input name="title" required maxlength="150" value="{{ old('title', $course->title) }}" class="field font-normal normal-case">
        @error('title') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
</div>
<label class="block text-sm font-bold uppercase">Анотація
    <textarea name="description" rows="4" required class="field font-normal normal-case">{{ old('description', $course->description) }}</textarea>
    @error('description') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
</label>
<div class="grid gap-5 md:grid-cols-3">
    <label class="block text-sm font-bold uppercase">Напрям
        <select name="direction_id" required class="field font-normal normal-case">
            @foreach ($directions as $direction)
                <option value="{{ $direction->id }}" @selected(old('direction_id', $course->direction_id) == $direction->id)>{{ $direction->name }}</option>
            @endforeach
        </select>
        @error('direction_id') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="block text-sm font-bold uppercase">Початок потоку
        <input type="datetime-local" name="starts_at" required value="{{ old('starts_at', $course->starts_at?->format('Y-m-d\TH:i')) }}" class="field font-normal">
        @error('starts_at') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="block text-sm font-bold uppercase">Завершення
        <input type="datetime-local" name="ends_at" required value="{{ old('ends_at', $course->ends_at?->format('Y-m-d\TH:i')) }}" class="field font-normal">
        @error('ends_at') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="block text-sm font-bold uppercase">Квота місць
        <input type="number" name="capacity" min="1" max="10000" required value="{{ old('capacity', $course->capacity ?? 20) }}" class="field font-normal">
        @error('capacity') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
    <label class="block text-sm font-bold uppercase">Статус
        <select name="status" class="field font-normal">
            @foreach (['draft', 'published', 'archived'] as $status)
                <option value="{{ $status }}" @selected(old('status', $course->status) === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </label>
    <label class="block text-sm font-bold uppercase">Зображення
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="field font-normal">
        @error('image') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
    </label>
</div>
@if ($course->image_path)
    <img class="w-40" src="{{ asset('storage/'.$course->image_path) }}" alt="Поточне зображення">
@endif
