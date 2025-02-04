<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo ">
        <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span style="color:var(--bs-primary);">
                    <i class="mdi mdi-archive-cog mdi-36px"></i>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">Controller</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <svg width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M11.4854 4.88844C11.0081 4.41121 10.2344 4.41121 9.75715 4.88844L4.51028 10.1353C4.03297 10.6126 4.03297 11.3865 4.51028 11.8638L9.75715 17.1107C10.2344 17.5879 11.0081 17.5879 11.4854 17.1107C11.9626 16.6334 11.9626 15.8597 11.4854 15.3824L7.96672 11.8638C7.48942 11.3865 7.48942 10.6126 7.96672 10.1353L11.4854 6.61667C11.9626 6.13943 11.9626 5.36568 11.4854 4.88844Z"
                    fill="currentColor" fill-opacity="0.6"></path>
                <path
                    d="M15.8683 4.88844L10.6214 10.1353C10.1441 10.6126 10.1441 11.3865 10.6214 11.8638L15.8683 17.1107C16.3455 17.5879 17.1192 17.5879 17.5965 17.1107C18.0737 16.6334 18.0737 15.8597 17.5965 15.3824L14.0778 11.8638C13.6005 11.3865 13.6005 10.6126 14.0778 10.1353L17.5965 6.61667C18.0737 6.13943 18.0737 5.36568 17.5965 4.88844C17.1192 4.41121 16.3455 4.41121 15.8683 4.88844Z"
                    fill="currentColor" fill-opacity="0.38"></path>
            </svg>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <!-- Header -->
        <li class="menu-header fw-medium mt-4">
            <span class="menu-header-text" data-i18n="Cont">Conteo</span>
        </li>

        @foreach ($menus as $menu)
            {{-- Si es un header, mostrarlo como un encabezado --}}
            @if (isset($menu['header']) && $menu['header'] === true)
                <li class="menu-header">
                    <span class="menu-header-text text-uppercase"
                        data-i18n="{{ $menu['dataI18n'] ?? '' }}">{{ $menu['text'] }}</span>
                </li>
            @else
                {{-- Si no es un header, procesarlo como un elemento de menú regular --}}
                @if (array_intersect($menu['roles'], [Auth::user()->rol]))
                    <li
                        class="menu-item {{ isset($menu['submenu']) ? setOpen(array_column($menu['submenu'], 'route'), 'open') : setActive($menu['route']) }}">
                        <a href="{{ isset($menu['submenu']) ? 'javascript:void(0);' : route($menu['route']) }}"
                            class="menu-link {{ isset($menu['submenu']) ? 'menu-toggle' : '' }}">
                            <i class="menu-icon tf-icons {{ $menu['icon'] ?? '' }}"></i>
                            <div data-i18n="{{ $menu['dataI18n'] ?? '' }}">{{ $menu['text'] }}</div>
                        </a>
                        @if (isset($menu['submenu']))
                            <ul class="menu-sub">
                                @foreach ($menu['submenu'] as $submenu)
                                    <li class="menu-item {{ setActive($submenu['route']) }}">
                                        <a href="{{ route($submenu['route']) }}" class="menu-link">
                                            <div data-i18n="{{ $submenu['dataI18n'] }}">{{ $submenu['text'] }}</div>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endif
            @endif
        @endforeach
    </ul>

</aside>
