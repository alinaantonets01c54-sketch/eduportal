<div class="grid border-b border-line sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($stats as $label => $value)
        <div class="border-line p-8 {{ !$loop->last ? 'lg:border-r' : 'bg-sand' }}">
            <p class="label-mono">{{ $label }}</p>
            <p class="mt-3 text-4xl font-bold">{{ $value }}</p>
        </div>
    @endforeach
</div>
