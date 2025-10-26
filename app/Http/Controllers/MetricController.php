<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Metric;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
class MetricController extends Controller
{
    // POST /api/metrics
     public function store(Request $request)
    {
        Log::info('📥 Received request to store metric', ['payload' => $request->all()]);

        try {
            $data = $request->validate([
                'server_id'   => 'required',
                'metric_type' => 'required',
                'value'       => 'required',
                'unit'        => 'nullable',
                'timestamp'   => 'nullable|date', // ✅ fixed typo (was nullabe)
            ]);

            // ✅ If timestamp not provided, use current time
            $data['timestamp'] = $data['timestamp'] ?? Carbon::now();

            Log::info('✅ Validation passed', ['validated_data' => $data]);

            $metric = Metric::create([
                'server_id'   => $data['server_id'],
                'metric_type' => $data['metric_type'],
                'value'       => $data['value'],
                'unit'        => $data['unit'] ?? null,
                'timestamp'   => $data['timestamp'],
            ]);

            Log::info('💾 Metric created successfully', ['metric' => $metric]);

            return response()->json([
                'message' => 'Metric stored successfully',
                'data' => $metric
            ], 201);

        } catch (\Exception $e) {
            Log::error('❌ Error storing metric', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }


    // GET /api/metrics
    public function index()
    {
        return Metric::latest()->take(10)->get();
    }
}
