<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return response()->json([
            'success' => true,
            'message' => 'List Data Items',
            'data' => $items
        ]);
    }

    public function store(StoreItemRequest $request)
    {
        $item = Item::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Item Created',
            'data' => $item
        ], 201);
    }

    public function show($id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Detail Data Item',
            'data' => $item
        ]);
    }

    public function update(UpdateItemRequest $request, $id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
            ], 404);
        }
        $item->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Item Updated',
            'data' => $item
        ]);
    }

    public function destroy($id)
    {
        $item = Item::find($id);
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item Not Found',
            ], 404);
        }
        $item->delete();
        return response()->json([
            'success' => true,
            'message' => 'Item Deleted'
        ]);
    }
}
