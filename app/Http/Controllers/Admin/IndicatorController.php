<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IndicatorController extends Controller
{
    public function index()
    {
        $indicators = Indicator::latest()->paginate(15);
        return view('admin.indicators.index', compact('indicators'));
    }

    public function create()
    {
        return view('admin.indicators.create', ['indicator' => new Indicator()]);
    }

    public function store(Request $request)
    {
        Indicator::create($this->validated($request));
        return redirect()->route('admin.indicators.index')->with('success', 'شاخص با موفقیت ثبت شد.');
    }

    public function edit(Indicator $indicator)
    {
        return view('admin.indicators.edit', compact('indicator'));
    }

    public function update(Request $request, Indicator $indicator)
    {
        $indicator->update($this->validated($request, $indicator));
        return redirect()->route('admin.indicators.index')->with('success', 'اطلاعات شاخص به‌روزرسانی شد.');
    }

    public function deactivate(Indicator $indicator)
    {
        $indicator->update(['status' => 'inactive']);
        return back()->with('success', 'شاخص غیرفعال شد؛ سابقه آن حفظ شده است.');
    }

    private function validated(Request $request, ?Indicator $indicator = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('indicators', 'code')->ignore($indicator?->id)],
            'data_type' => ['required', Rule::in(['numeric', 'integer', 'string', 'boolean', 'date', 'datetime', 'json'])],
            'unit' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
