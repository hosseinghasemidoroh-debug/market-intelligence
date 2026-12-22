<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Indicator;
use App\Models\IndicatorRelationship;
use App\Models\Market;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'marketsCount' => Market::count(),
            'activeMarketsCount' => Market::where('status', 'active')->count(),
            'indicatorsCount' => Indicator::count(),
            'activeIndicatorsCount' => Indicator::where('status', 'active')->count(),
            'relationshipsCount' => IndicatorRelationship::count(),
            'activeRelationshipsCount' => IndicatorRelationship::where('status', 'active')->count(),
        ]);
    }
}
