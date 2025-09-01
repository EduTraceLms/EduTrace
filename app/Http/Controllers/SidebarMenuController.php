<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidebarMenu;
use Illuminate\Support\Facades\Validator; 


class SidebarMenuController extends Controller
{
    public function index()
    {
        $menus = SidebarMenu::orderBy('order_no')->get();

        // This will load resources/views/menus/index.blade.php
        return view('menus.index', compact('menus'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'menu_name' => 'required|string|max:100',
            'menu_url'  => 'required|string|max:255',
            'menu_icon' => 'nullable|string|max:100',
            'parent_id' => 'nullable|integer|exists:sidebar_menus,menu_id',
            'order_no'  => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        SidebarMenu::create($request->all());

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu added successfully!');
    }
public function update(Request $request, $id)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'menu_url'  => 'required|string|max:255',
            'menu_icon' => 'nullable|string|max:255',
            'parent_id' => 'nullable|integer',
            'order_no'  => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $menu = SidebarMenu::findOrFail($id);

        $menu->update([
            'menu_name' => $request->menu_name,
            'menu_url'  => $request->menu_url,
            'menu_icon' => $request->menu_icon,
            'parent_id' => $request->parent_id ?: null,
            'order_no'  => $request->order_no ?? 0,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu updated successfully!');
    }

    /**
     * Remove the specified menu from storage.
     */
    public function destroy($id)
    {
        $menu = SidebarMenu::findOrFail($id);
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully!');
    }

    
}
