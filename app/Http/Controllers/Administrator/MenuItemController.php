<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;

class MenuItemController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'title' => 'required',
        ]);

        MenuItem::create($request->all());
        return redirect()->back()->with('message', 'Menu item added successfully!');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:menu_items,id',
            'title' => 'required',
        ]);

        $item = MenuItem::findOrFail($request->id);
        $item->update($request->all());
        return redirect()->back()->with('message', 'Menu item updated successfully!');
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:menu_items,id',
        ]);
        
        $item = MenuItem::findOrFail($request->id);
        $item->delete();
        
        return redirect()->back()->with('message', 'Menu item deleted successfully!');
    }

    public function order(Request $request)
    {
        $menuItems = json_decode($request->get('order'));
        $this->orderMenu($menuItems, null);
        return response()->json(['message' => 'Order updated successfully!']);
    }

    private function orderMenu(array $menuItems, $parentId)
    {
        foreach ($menuItems as $index => $item) {
            $menuItem = MenuItem::findOrFail($item->id);
            $menuItem->update([
                'order' => $index + 1,
                'parent_id' => $parentId
            ]);

            if (isset($item->children)) {
                $this->orderMenu($item->children, $menuItem->id);
            }
        }
    }
}
