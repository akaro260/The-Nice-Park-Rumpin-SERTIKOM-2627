<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FinancialEntryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $entry = $this->validatedData($request);
        $entry['created_by'] = $request->user()->id;

        FinancialEntry::query()->create($entry);

        return to_route('admin.finance.index')
            ->with('success', 'Catatan keuangan berhasil ditambahkan.');
    }

    public function update(Request $request, FinancialEntry $entry): RedirectResponse
    {
        $entry->update($this->validatedData($request));

        return to_route('admin.finance.index')
            ->with('success', 'Catatan keuangan berhasil diperbarui.');
    }

    public function destroy(FinancialEntry $entry): RedirectResponse
    {
        $entry->delete();

        return to_route('admin.finance.index')
            ->with('success', 'Catatan keuangan berhasil dihapus.');
    }

    /**
     * @return array{type: string, category: string, description: ?string, amount: int, occurred_on: string}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'amount' => ['required', 'integer', 'min:1', 'max:9999999999'],
            'occurred_on' => ['required', 'date_format:Y-m-d'],
        ]);
    }
}
