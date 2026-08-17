<div class="vertical-menu">
    <div class="h-100">
        <div class="user-wid sidebar-profile text-center py-4">
            <div class="user-img">
                <img src="{{ userAvatarUrl(getInfoLogin()->image, getInfoLogin()->name) }}" alt=""
                    class="avatar-md mx-auto rounded-circle">
            </div>

            <div class="mt-3">
                <a href="#" class="text-reset sidebar-profile-name font-size-14">{{ ucfirst(getInfoLogin()->name) }}</a>
                <p class="sidebar-profile-role mt-1 mb-2">{{ formatRoleName(session('switchRoles')) }}</p>
                <div class="dropdown dropend">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-lock"></i>
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        @foreach (getAvailableRoles() as $role)
                            @if (userHasRole($role))
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('apps.switcher', ['role' => $role]) }}">{{ formatRoleName($role) }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                @include('administrator.layout.partials.side-nav-items', [
                    'items' => $sidebarMenu ?? \App\Support\AdminNavigation::items(),
                    'sidebarBadges' => $sidebarBadges ?? [],
                ])
            </ul>
        </div>
    </div>
</div>
