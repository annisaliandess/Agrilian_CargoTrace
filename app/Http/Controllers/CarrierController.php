<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    /**
     * Display the 4 multimodal expedition carriers.
     */
    public function index(): View
    {
        $carriers = Carrier::where('is_active', true)
            ->withCount(['shipments', 'shipments as on_time_count' => function ($q) {
                $q->where('is_delayed', false);
            }])
            ->withSum('shipments', 'weight_kg')
            ->get();

        return view('carriers.index', compact('carriers'));
    }
}
