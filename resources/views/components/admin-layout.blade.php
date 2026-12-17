@props([
    'title' => null,
])

<div>
    @include('layouts.admin', [
        'title' => $title,
        'header' => $header ?? null,
    ])
</div>