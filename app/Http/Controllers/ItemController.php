<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

// ITCS333 A8: items api (list, add, get one, update, delete)
class ItemController extends Controller
{
    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request)
    {
        // laravel sends the 422 by itself if this fails
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
        ]);
        $data['stock'] = $data['stock'] ?? 0;

        $item = Item::create($data);

        return response()->json($item, 201);
    }

    public function show(string $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['error' => 'not found'], 404);
        }

        return response()->json($item);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['error' => 'not found'], 404);
        }

        // no stock in the request = keep the old one
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
        ]);
        $item->update($data);

        return response()->json($item);
    }

    public function destroy(string $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json(['error' => 'not found'], 404);
        }

        $item->delete();

        return response()->json(['deleted' => true]);
    }
}
