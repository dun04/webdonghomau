@props(['title' => null, 'subtitle' => null])

<div class="stat">
    @if ($title)
        <div class="stat-label">{{ $title }}</div>
    @endif
    @if ($subtitle)
        <div class="page-subtitle">{{ $subtitle }}</div>
    @endif
    <div {{ $attributes }}>{{ $slot }}</div>
</div>