<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Flow;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats(): JsonResponse
    {
        $totalFlows = Flow::count();
        $normalFlows = Flow::where('label', 'Normal')->count();
        $attackFlows = Flow::where('label', 'Attack')->count();
        
        // Recent activity (last 24 hours)
        $recentFlows = Flow::where('created_at', '>=', now()->subDay())->count();
        $recentAttacks = Flow::where('label', 'Attack')
            ->where('created_at', '>=', now()->subDay())
            ->count();

        // Attack percentage
        $attackPercentage = $totalFlows > 0 
            ? round(($attackFlows / $totalFlows) * 100, 2) 
            : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'total_flows' => $totalFlows,
                'normal_flows' => $normalFlows,
                'attack_flows' => $attackFlows,
                'attack_percentage' => $attackPercentage,
                'recent_flows_24h' => $recentFlows,
                'recent_attacks_24h' => $recentAttacks,
            ]
        ], 200);
    }

    /**
     * Get recent activity
     */
    public function recentActivity(): JsonResponse
    {
        $recentFlows = Flow::with([
            'fwdPacket',
            'bwdPacket',
            'flags',
        ])
        ->latest()
        ->limit(20)
        ->get();

        return response()->json([
            'success' => true,
            'data' => $recentFlows
        ], 200);
    }

    /**
     * Get chart data
     */
    public function charts(): JsonResponse
    {
        // Flows per day (last 7 days)
        $flowsPerDay = Flow::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN label = "Attack" THEN 1 ELSE 0 END) as attacks'),
            DB::raw('SUM(CASE WHEN label = "Normal" THEN 1 ELSE 0 END) as normal')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Top destination ports
        $topPorts = Flow::select('destination_port', DB::raw('COUNT(*) as count'))
            ->whereNotNull('destination_port')
            ->groupBy('destination_port')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'flows_per_day' => $flowsPerDay,
                'top_destination_ports' => $topPorts,
            ]
        ], 200);
    }
}