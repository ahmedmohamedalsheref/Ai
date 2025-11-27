<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Flow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlowController extends Controller
{
    /**
     * Display a listing of flows
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $label = $request->get('label'); // Filter: Normal or Attack

        $query = Flow::query()->with([
            'fwdPacket',
            'bwdPacket',
            'flags',
            'packetStats',
            'activeIdleTime'
        ])->latest();

        // Filter by label if provided
        if ($label && in_array($label, ['Normal', 'Attack'])) {
            $query->where('label', $label);
        }

        $flows = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $flows
        ], 200);
    }

    /**
     * Store a newly created flow (من الـ AI)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'destination_port' => 'nullable|integer',
            'flow_duration' => 'nullable|numeric',
            'total_fwd_packets' => 'nullable|integer',
            'total_bwd_packets' => 'nullable|integer',
            'flow_bytes_per_s' => 'nullable|numeric',
            'flow_packets_per_s' => 'nullable|numeric',
            'flow_iat_mean' => 'nullable|numeric',
            'flow_iat_std' => 'nullable|numeric',
            'flow_iat_max' => 'nullable|numeric',
            'flow_iat_min' => 'nullable|numeric',
            'label' => 'nullable|in:Normal,Attack',
            
            // Related data (optional)
            'fwd_packet' => 'nullable|array',
            'bwd_packet' => 'nullable|array',
            'flags' => 'nullable|array',
            'packet_stats' => 'nullable|array',
            'active_idle_time' => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            // Create flow
            $flow = Flow::create($validated);

            // Create related records if provided
            if (isset($validated['fwd_packet'])) {
                $flow->fwdPacket()->create($validated['fwd_packet']);
            }

            if (isset($validated['bwd_packet'])) {
                $flow->bwdPacket()->create($validated['bwd_packet']);
            }

            if (isset($validated['flags'])) {
                $flow->flags()->create($validated['flags']);
            }

            if (isset($validated['packet_stats'])) {
                $flow->packetStats()->create($validated['packet_stats']);
            }

            if (isset($validated['active_idle_time'])) {
                $flow->activeIdleTime()->create($validated['active_idle_time']);
            }

            DB::commit();

            // Load relationships
            $flow->load([
                'fwdPacket',
                'bwdPacket',
                'flags',
                'packetStats',
                'activeIdleTime'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Flow created successfully',
                'data' => $flow
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create flow',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified flow
     */
    public function show(string $id): JsonResponse
    {
        $flow = Flow::with([
            'fwdPacket',
            'bwdPacket',
            'flags',
            'packetStats',
            'activeIdleTime'
        ])->find($id);

        if (!$flow) {
            return response()->json([
                'success' => false,
                'message' => 'Flow not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $flow
        ], 200);
    }

    /**
     * Update the specified flow
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $flow = Flow::find($id);

        if (!$flow) {
            return response()->json([
                'success' => false,
                'message' => 'Flow not found'
            ], 404);
        }

        $validated = $request->validate([
            'destination_port' => 'nullable|integer',
            'flow_duration' => 'nullable|numeric',
            'total_fwd_packets' => 'nullable|integer',
            'total_bwd_packets' => 'nullable|integer',
            'flow_bytes_per_s' => 'nullable|numeric',
            'flow_packets_per_s' => 'nullable|numeric',
            'flow_iat_mean' => 'nullable|numeric',
            'flow_iat_std' => 'nullable|numeric',
            'flow_iat_max' => 'nullable|numeric',
            'flow_iat_min' => 'nullable|numeric',
            'label' => 'nullable|in:Normal,Attack',
        ]);

        $flow->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Flow updated successfully',
            'data' => $flow
        ], 200);
    }

    /**
     * Remove the specified flow
     */
    public function destroy(string $id): JsonResponse
    {
        $flow = Flow::find($id);

        if (!$flow) {
            return response()->json([
                'success' => false,
                'message' => 'Flow not found'
            ], 404);
        }

        $flow->delete(); // Cascade delete will remove related records

        return response()->json([
            'success' => true,
            'message' => 'Flow deleted successfully'
        ], 200);
    }

    /**
     * Get statistics
     */
    public function stats(): JsonResponse
    {
        $totalFlows = Flow::count();
        $normalFlows = Flow::where('label', 'Normal')->count();
        $attackFlows = Flow::where('label', 'Attack')->count();
        $recentFlows = Flow::where('created_at', '>=', now()->subDay())->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_flows' => $totalFlows,
                'normal_flows' => $normalFlows,
                'attack_flows' => $attackFlows,
                'recent_flows_24h' => $recentFlows,
                'attack_percentage' => $totalFlows > 0 ? round(($attackFlows / $totalFlows) * 100, 2) : 0,
            ]
        ], 200);
    }
}