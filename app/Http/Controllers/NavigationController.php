<?php

namespace App\Http\Controllers;

use App\Models\NavigationItem;
use App\Models\Page;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function index()
    {
        $navigationItems = NavigationItem::with('page')->orderBy('order')->get();
        return view('navigation.index', compact('navigationItems'));
    }

    public function create()
    {
        $pages = Page::all();
        return view('navigation.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'page_id' => 'required|exists:pages,id',
            'order' => 'nullable|integer',
        ]);

        NavigationItem::create($request->all());

        return redirect()->route('navigation.index')->with('success', 'Navigation item created successfully.');
    }

    public function edit(NavigationItem $navigation)
    {
        $pages = Page::all();
        return view('navigation.edit', compact('navigation', 'pages'));
    }

    public function update(Request $request, NavigationItem $navigation)
    {
        $request->validate([
            'label' => 'required|string|max:255',
            'page_id' => 'required|exists:pages,id',
            'order' => 'nullable|integer',
        ]);

        $navigation->update($request->all());

        return redirect()->route('navigation.index')->with('success', 'Navigation item updated successfully.');
    }

    public function destroy(NavigationItem $navigation)
    {
        $navigation->delete();
        return redirect()->route('navigation.index')->with('success', 'Navigation item deleted successfully.');
    }
}