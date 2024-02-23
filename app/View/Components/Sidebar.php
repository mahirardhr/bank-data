<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     */


    public array $sidebarMenu;

    public function __construct()
    {
        $sidebarMenu = [
            [
                'name' => 'Dashboard',
                'is_has_sub_menu' => false,
                'icon' => 'box',
                'link_group' => 'dashboard',
                'link' => route('dashboard')
            ],
            [
                'name' => 'Manajemen Menu',
                'is_has_sub_menu' => false,
                'icon' => 'layout',
                'link_group' => 'manajemen-menu',
                'link' => route('manajemen-menu.index')
            ]
        ];
        $this->sidebarMenu = $sidebarMenu;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }
}
