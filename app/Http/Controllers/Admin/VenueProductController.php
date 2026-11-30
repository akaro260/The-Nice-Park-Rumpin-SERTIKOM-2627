<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VenueProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VenueProductController extends Controller
{
    public function index(): View
    {
        $products = VenueProduct::query()
            ->orderBy('name')
            ->paginate(15);

        return view('admin.inventory.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.inventory.form', [
            'product' => new VenueProduct([
                'stock_quantity' => 0,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $product = VenueProduct::query()->create($this->validatedData($request));

        return to_route('admin.inventory.edit', $product)
            ->with('success', 'Produk inventaris berhasil ditambahkan.');
    }

    public function edit(VenueProduct $inventory): View
    {
        return view('admin.inventory.form', ['product' => $inventory]);
    }

    public function update(Request $request, VenueProduct $inventory): RedirectResponse
    {
        $inventory->update($this->validatedData($request));

        return to_route('admin.inventory.index')
            ->with('success', 'Produk inventaris berhasil diperbarui.');
    }

    public function destroy(VenueProduct $inventory): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($inventory): bool {
            $product = VenueProduct::query()
                ->lockForUpdate()
                ->findOrFail($inventory->id);

            if ($product->stock_quantity > 0) {
                return false;
            }

            $product->delete();

            return true;
        });

        if (! $deleted) {
            return to_route('admin.inventory.index')
                ->with('error', 'Stok masih tersedia. Catat stok menjadi nol sebelum menghapus produk.');
        }

        return to_route('admin.inventory.index')
            ->with('success', 'Produk inventaris berhasil dihapus.');
    }

    /**
     * @return array{
     *     name: string,
     *     category: string,
     *     description: ?string,
     *     unit: string,
     *     stock_quantity: int,
     *     cost_price: int,
     *     selling_price: int,
     *     is_active: bool
     * }
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'unit' => ['required', 'string', 'max:32'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'cost_price' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'selling_price' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'is_active' => ['required', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
