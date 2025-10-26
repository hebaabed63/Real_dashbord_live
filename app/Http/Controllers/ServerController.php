<?php

namespace App\Http\Controllers;

use App\Models\Server;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServerController extends Controller
{
    /**
     * Display all servers.
     */
    public function index()
    {
        $servers = Server::all();
        return response()->json($servers);
    }

    /**
     * Register a new server.
     */
    public function store(Request $request)
    {
         Log::info('✅ Here the store function');
        $data = $request->validate([
            'server_name' => 'required|string|max:100',
            'ip_address'  => 'nullable|string|max:50',
            'location'    => 'nullable|string|max:100',
            'status'      => 'nullable|in:active,inactive',
        ]);
        Log::info('✅ Validation passed', ['validated_data' => $data]);

        $server = Server::create($data);
Log::info('💾 server created successfully', ['server' => $server]);
        return response()->json([
            'message' => 'Server registered successfully',
            'data' => $server
        ], 201);
    }

   

   
}
