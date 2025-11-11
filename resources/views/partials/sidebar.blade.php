<div id="sidebar">
    <div class="sidebar-brand">
    <img src="{{ asset('assets/edulogo.png') }}" alt="Edutrace" style="width:40px;"> Edutrace
    </div>

    <ul class="sidebar-nav mt-4">
        @foreach($menus->where('parent_id', null)->sortBy('order_no') as $menu)
            <li class="sidebar-item">
                <a href="{{ url($menu->menu_url) }}"
                   class="sidebar-link {{ request()->is(trim($menu->menu_url, '/').'*') ? 'active' : '' }}">
                    <i class="{{ $menu->menu_icon }}"></i> {{ $menu->menu_name }}
                </a>

                @php
                    $children = $menus->where('parent_id', $menu->menu_id)->sortBy('order_no');
                @endphp

                @if($children->count())
                    <ul class="sidebar-subnav">
                        @foreach($children as $child)
                            <li class="sidebar-item">
                                <a href="{{ url($child->menu_url) }}"
                                   class="sidebar-link {{ request()->is(trim($child->menu_url, '/').'*') ? 'active' : '' }}">
                                    <i class="{{ $child->menu_icon }}"></i> {{ $child->menu_name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ul>
</div>
