<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('administrator.menus.index', compact('menus'));
    }

    public function add()
    {
        return view('administrator.menus.add');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'machine_name' => 'required|unique:menus,machine_name',
        ]);

        Menu::create($request->all());
        return redirect()->route('admin-menus')->with('message', 'Menu created successfully!');
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return view('administrator.menus.show', compact('menu'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:menus,id',
            'name' => 'required',
            'machine_name' => 'required|unique:menus,machine_name,' . $request->id,
        ]);

        $menu = Menu::findOrFail($request->id);
        $menu->update($request->all());
        return redirect()->back()->with('message', 'Menu updated successfully!');
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:menus,id',
        ]);
        
        $menu = Menu::findOrFail($request->id);
        $menu->delete();
        
        return redirect()->back()->with('message', 'Menu deleted successfully!');
    }

    public function builder($id)
    {
        $menu = Menu::with('parent_items.children')->findOrFail($id);
        return view('administrator.menus.builder', compact('menu'));
    }
}
