<div class="border-b border-line bg-sand px-10 py-6"><h2 class="text-xl font-bold">Топ-5 дисциплін за кількістю активних заявок</h2></div>
<div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Шифр</th><th>Назва дисципліни</th><th>Напрям</th><th>Активні / квота</th><th class="text-right">Відомість</th></tr></thead>
    <tbody>
    @foreach ($top as $course)
        <tr><td class="font-mono font-bold">{{ $course->code }}</td><td class="font-bold">{{ $course->title }}</td><td>{{ $course->direction->name }}</td>
            <td class="font-mono font-bold">{{ $course->active_enrollments_count }} / {{ $course->capacity }}</td>
            <td class="text-right"><a href="{{ route('admin.courses.enrollments', $course) }}" class="font-bold uppercase underline">Список слухачів</a></td></tr>
    @endforeach
    </tbody>
</table></div>
