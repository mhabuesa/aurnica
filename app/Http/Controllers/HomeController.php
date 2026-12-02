<?php

namespace App\Http\Controllers;

use App\Traits\FraudCheckerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Raziul\Sslcommerz\Facades\Sslcommerz;
use App\Services\AdminDashboardService;

class HomeController extends Controller
{
    use FraudCheckerTrait;
    public function dashboard(Request $request, AdminDashboardService $dashboardService)
    {
        $period = in_array($request->query('period'), ['all', 'today', 'month'], true)
            ? $request->query('period')
            : 'month';

        return view('backend.index', $dashboardService->summary($period));
    }

    public function dashboardAnalytics(Request $request, AdminDashboardService $dashboardService)
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:year,month,week'],
        ]);

        return response()->json(
            $dashboardService->analytics($validated['period'] ?? 'year')
        );
    }


    public function fraudCheck()
    {
        $data = $this->checkFraud('01712803497');
        dd($data);
    }
    public function CheckBalance() {}

    public function success(Request $request)
    {
        dd($request->all());
    }
}
