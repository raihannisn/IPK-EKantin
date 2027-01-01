<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function cashier(Request $request): View|JsonResponse
    {
        $data = $this->dashboardService->getCashierDashboard();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data dashboard kasir berhasil diambil.',
                'dashboard' => $data,
            ]);
        }

        return view('dashboard', [
            'roleLabel' => 'Kasir',
            'dashboardData' => $data,
            ...StaffWorkspaceController::buildCashierDashboardViewData($data),
        ]);
    }

    public function kitchen(Request $request): View|JsonResponse
    {
        $data = $this->dashboardService->getKitchenDashboard();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data dashboard petugas dapur berhasil diambil.',
                'dashboard' => $data,
            ]);
        }

        return view('dashboard', [
            'roleLabel' => 'Dapur',
            'dashboardData' => $data,
            ...StaffWorkspaceController::buildKitchenQueueViewData($data),
        ]);
    }

    public function customer(Request $request): View|JsonResponse
    {
        $data = $this->dashboardService->getCustomerDashboard($request->user());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data dashboard pembeli berhasil diambil.',
                'dashboard' => $data,
            ]);
        }

        return view('dashboard', [
            'roleLabel' => 'Pembeli',
            'dashboardData' => $data,
        ]);
    }
}