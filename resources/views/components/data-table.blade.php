@props([
    'minWidth' => 'min-w-[900px]',
])

<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full {{ $minWidth }} border-collapse">
        <thead>
            <tr class="border-b border-neutral-100">
                {{ $head }}
            </tr>
        </thead>

        <tbody class="divide-y divide-neutral-100">
            {{ $slot }}
        </tbody>
    </table>
</div>

@isset($footer)
    {{ $footer }}
@endisset
