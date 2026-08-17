@php
    $hasChildren = ! empty($item['children']);
    $hasIcon = ! empty($item['icon']);
    $badgeCount = \App\Support\AdminNavigation::badgeCount($item, $sidebarBadges ?? []);
    $href = $hasChildren
        ? 'javascript: void(0);'
        : (isset($item['route']) ? route($item['route']) : '#');

    $linkClasses = [];
    if ($hasChildren) {
        $linkClasses[] = 'has-arrow';
    }
    if ($hasIcon || $hasChildren) {
        $linkClasses[] = 'waves-effect';
    }
@endphp
<li>
    <a href="{{ $href }}"@if ($linkClasses) class="{{ implode(' ', $linkClasses) }}"@endif>
        @if ($hasIcon)
            <i class="{{ $item['icon'] }}"></i>
            <span>{{ $item['label'] }}</span>
        @else
            {{ $item['label'] }}
        @endif
        @include('administrator.layout.partials.notif-badge', ['count' => $badgeCount])
    </a>
    @if ($hasChildren)
        <ul class="sub-menu" aria-expanded="false">
            @include('administrator.layout.partials.side-nav-items', [
                'items' => $item['children'],
                'sidebarBadges' => $sidebarBadges ?? [],
            ])
        </ul>
    @endif
</li>
