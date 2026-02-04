<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // ADD THIS LINE

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::query();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                  ->orWhere('item_code', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        
        $inventory = $query->latest()->paginate(10);
        
        // Calculate statistics
        $totalItems = Inventory::count();
        $totalValue = Inventory::sum(DB::raw('current_stock * unit_price')); // NOW WORKS
        $lowStock = Inventory::whereColumn('current_stock', '<', 'minimum_stock')->count();
        $outOfStock = Inventory::where('current_stock', 0)->count();
        
        $inventoryStats = [
            'total_items' => $totalItems,
            'total_value' => $totalValue,
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
        ];
        
        $lowStockItems = Inventory::whereColumn('current_stock', '<', 'minimum_stock')
            ->where('current_stock', '>', 0)
            ->get();
        
        return view('inventory.index', compact('inventory', 'inventoryStats', 'lowStockItems'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'category' => 'required|in:medicine,vaccine,supplies,equipment',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'storage_location' => 'nullable|string|max:255',
        ]);
        
        // Generate item code
        $lastItem = Inventory::where('category', $validated['category'])
            ->orderBy('id', 'desc')
            ->first();
        
        $prefix = strtoupper(substr($validated['category'], 0, 3));
        $nextId = $lastItem ? (int) substr($lastItem->item_code, 4) + 1 : 1;
        $validated['item_code'] = $prefix . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        
        Inventory::create($validated);
        
        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item added successfully.');
    }

    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'category' => 'required|in:medicine,vaccine,supplies,equipment',
            'current_stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'storage_location' => 'nullable|string|max:255',
        ]);
        
        $inventory->update($validated);
        
        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        
        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }

    public function restock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        
        $inventory = Inventory::findOrFail($id);
        $inventory->current_stock += $request->quantity;
        $inventory->save();
        
        return redirect()->route('inventory.index')
            ->with('success', 'Item restocked successfully.');
    }
}