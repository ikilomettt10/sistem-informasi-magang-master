@foreach ($items as $item)
    @if (\App\Support\AdminNavigation::passesRoleGates($item))
        @if (! isset($item['can']))
            @include('administrator.layout.partials.side-nav-entry', [
                'item' => $item,
                'sidebarBadges' => $sidebarBadges ?? [],
            ])
        @elseif (is_array($item['can']))
            @canany($item['can'])
                @include('administrator.layout.partials.side-nav-entry', [
                    'item' => $item,
                    'sidebarBadges' => $sidebarBadges ?? [],
                ])
            @endcanany
        @else
            @can($item['can'])
                @include('administrator.layout.partials.side-nav-entry', [
                    'item' => $item,
                    'sidebarBadges' => $sidebarBadges ?? [],
                ])
            @endcan
        @endif
    @endif
@endforeach
