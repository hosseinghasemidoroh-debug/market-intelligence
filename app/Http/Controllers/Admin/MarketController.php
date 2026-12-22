<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarketController extends Controller
{
    public function index()
    {
        $markets = Market::latest()->paginate(15);
        return view('admin.markets.index', compact('markets'));
    }

    public function create()
    {
        return view('admin.markets.create', ['market' => new Market()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Market::create($data);

        return redirect()->route('admin.markets.index')->with('success', 'بازار با موفقیت ثبت شد.');
    }

    public function edit(Market $market)
    {
        return view('admin.markets.edit', compact('market'));
    }

    public function update(Request $request, Market $market)
    {
        $market->update($this->validated($request, $market));
        return redirect()->route('admin.markets.index')->with('success', 'اطلاعات بازار به‌روزرسانی شد.');
    }

    public function deactivate(Market $market)
    {
        $market->update(['status' => 'inactive']);
        return back()->with('success', 'بازار غیرفعال شد؛ سابقه آن حفظ شده است.');
    }

    private function validated(Request $request, ?Market $market = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('markets', 'code')->ignore($market?->id)],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
