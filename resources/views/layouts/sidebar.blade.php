@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();
    $currentPath = request()->path();
@endphp

<aside id="sidebar"
    class="fixed flex flex-col top-0 left-0 px-5 bg-white text-gray-900 h-screen border-r border-gray-200 z-[99999] w-[290px] transition-all duration-300"
    x-data="{
        openSubmenus: {},
        init() { this.initializeActiveMenus(); },
        initializeActiveMenus() {
            const currentPath = '{{ $currentPath }}';
            @foreach ($menuGroups as $groupIndex => $menuGroup)
                @foreach ($menuGroup['items'] as $itemIndex => $item)
                    @if (isset($item['subItems']))
                        @foreach ($item['subItems'] as $subItem)
                            if (currentPath === '{{ ltrim($subItem['path'], '/') }}' ||
                                window.location.pathname === '{{ $subItem['path'] }}') {
                                this.openSubmenus['{{ $groupIndex }}-{{ $itemIndex }}'] = true;
                            }
                        @endforeach
                    @endif
                @endforeach
            @endforeach
        },
        toggleSubmenu(groupIndex, itemIndex) {
            const key = groupIndex + '-' + itemIndex;
            const newState = !this.openSubmenus[key];
            if (newState) { this.openSubmenus = {}; }
            this.openSubmenus[key] = newState;
        },
        isSubmenuOpen(groupIndex, itemIndex) {
            return this.openSubmenus[groupIndex + '-' + itemIndex] || false;
        },
        isActive(path) {
            return window.location.pathname === path ||
                   '{{ $currentPath }}' === path.replace(/^\//, '');
        }
    }"
    :class="{
        'translate-x-0': $store.sidebar.isExpanded,
        '-translate-x-full': !$store.sidebar.isExpanded && !$store.sidebar.isMobileOpen,
        'translate-x-0': $store.sidebar.isMobileOpen
    }">

    {{-- Logo --}}
    <div class="pt-8 pb-6 border-b border-gray-100">
        <a href="/dashboard" class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl flex-shrink-0"
                style="background: linear-gradient(135deg, #1e3a5f, #2563eb);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2V22M12 2L9 5M12 2L15 5M12 22L9 19M12 22L15 19" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 12H22M2 12L5 9M2 12L5 15M22 12L19 9M22 12L19 15" stroke="rgba(147,197,253,0.9)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="text-lg font-bold tracking-widest uppercase"
                style="background: linear-gradient(135deg, #1e3a5f, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Frozeria
            </span>
        </a>
    </div>

    {{-- Navigation --}}
    <div class="flex-1 overflow-y-auto py-6 no-scrollbar">
        <nav>
            <div class="flex flex-col gap-6">
                @foreach ($menuGroups as $groupIndex => $menuGroup)
                    <div>
                        {{-- Menu Items --}}
                        <ul class="space-y-1">
                            @foreach ($menuGroup['items'] as $itemIndex => $item)
                                <li>
                                    @if (isset($item['subItems']))
                                        {{-- Item dengan submenu --}}
                                        <button
                                            @click="toggleSubmenu({{ $groupIndex }}, {{ $itemIndex }})"
                                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150"
                                            :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})
                                                ? 'bg-blue-50 text-blue-700'
                                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'">
                                            <span class="flex-shrink-0 w-5 h-5"
                                                :class="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})
                                                    ? 'text-blue-600' : 'text-gray-400'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span class="flex-1 text-left">{{ $item['name'] }}</span>
                                            <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200 text-gray-400"
                                                :class="{ 'rotate-180 text-blue-500': isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }}) }"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>

                                        <div x-show="isSubmenuOpen({{ $groupIndex }}, {{ $itemIndex }})"
                                            x-transition:enter="transition ease-out duration-100"
                                            x-transition:enter-start="opacity-0 -translate-y-1"
                                            x-transition:enter-end="opacity-100 translate-y-0">
                                            <ul class="mt-1 ml-8 space-y-1">
                                                @foreach ($item['subItems'] as $subItem)
                                                    <li>
                                                        <a href="{{ $subItem['path'] }}"
                                                            class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors duration-150"
                                                            :class="isActive('{{ $subItem['path'] }}')
                                                                ? 'bg-blue-50 text-blue-700 font-medium'
                                                                : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'">
                                                            <span class="w-1.5 h-1.5 rounded-full flex-shrink-0"
                                                                :class="isActive('{{ $subItem['path'] }}') ? 'bg-blue-500' : 'bg-gray-300'">
                                                            </span>
                                                            {{ $subItem['name'] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        {{-- Item biasa --}}
                                        <a href="{{ $item['path'] }}"
                                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150"
                                            :class="isActive('{{ $item['path'] }}')
                                                ? 'bg-blue-50 text-blue-700'
                                                : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'">
                                            <span class="flex-shrink-0 w-5 h-5"
                                                :class="isActive('{{ $item['path'] }}') ? 'text-blue-600' : 'text-gray-400'">
                                                {!! MenuHelper::getIconSvg($item['icon']) !!}
                                            </span>
                                            <span>{{ $item['name'] }}</span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>
    </div>
</aside>

{{-- Mobile Overlay --}}
<div x-show="$store.sidebar.isMobileOpen"
    @click="$store.sidebar.setMobileOpen(false)"
    class="fixed inset-0 z-[99998] bg-gray-900/50 xl:hidden">
</div>