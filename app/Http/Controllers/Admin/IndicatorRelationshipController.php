<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use App\Models\IndicatorRelationship;
use App\Models\Market;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class IndicatorRelationshipController extends Controller
{
    public function index()
    {
        $relationships = IndicatorRelationship::with(['market', 'indicator', 'creator'])
            ->latest()->paginate(15);

        return view('admin.relationships.index', compact('relationships'));
    }

    public function create()
    {
        return view('admin.relationships.create', [
            'relationship' => new IndicatorRelationship(),
            'markets' => Market::where('status', 'active')->orderBy('name')->get(),
            'indicators' => Indicator::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        IndicatorRelationship::create($data);

        return redirect()->route('admin.relationships.index')->with('success', 'رابطه شاخص و بازار ثبت شد.');
    }

    public function edit(IndicatorRelationship $relationship)
    {
        return view('admin.relationships.edit', [
            'relationship' => $relationship,
            'markets' => Market::orderBy('name')->get(),
            'indicators' => Indicator::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, IndicatorRelationship $relationship)
    {
        $relationship->update($this->validated($request));
        return redirect()->route('admin.relationships.index')->with('success', 'رابطه به‌روزرسانی شد.');
    }

    public function deactivate(IndicatorRelationship $relationship)
    {
        $relationship->update(['status' => 'inactive']);
        return back()->with('success', 'رابطه غیرفعال شد.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'market_id' => ['required', 'integer', 'exists:markets,id'],
            'indicator_id' => ['required', 'integer', 'exists:indicators,id'],
            'coefficient' => ['required', 'numeric', 'between:-1,1'],
            'direction' => ['required', Rule::in(['direct', 'inverse', 'neutral'])],
            'strength' => ['required', Rule::in(['weak', 'medium', 'strong'])],
            'time_horizon' => ['required', Rule::in(['short', 'medium', 'long'])],
            'resolution_mode' => ['required', Rule::in(['inherit', 'override', 'independent', 'combine'])],
            'priority' => ['required', 'integer', 'min:0', 'max:100000'],
            'rationale' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['draft', 'active', 'inactive'])],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after:valid_from'],
        ]);

        validator($data, [])->after(function (Validator $validator) use ($data) {
            $coefficient = (float) $data['coefficient'];
            $direction = $data['direction'];

            if (($direction === 'direct' && $coefficient <= 0)
                || ($direction === 'inverse' && $coefficient >= 0)
                || ($direction === 'neutral' && $coefficient != 0.0)) {
                $validator->errors()->add('coefficient', 'ضریب با جهت اثر انتخاب‌شده سازگار نیست.');
            }
        })->validate();

        return $data;
    }
}
