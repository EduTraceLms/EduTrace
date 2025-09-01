<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\SidebarMenu;

class Sidebar extends Component
{
    public function render(): View|Closure|string
    {
        $menus = SidebarMenu::where('is_active', 1)
            ->orderBy('order_no')
            ->get();

        return view('components.sidebar', compact('menus'));
    }
}
