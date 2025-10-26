<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Server;

class ServersTableSeeder extends Seeder
{
    public function run(): void
    {
        $servers = [
            [
                'server_name' => 'Server A',
                'ip_address'  => '192.168.1.10',
                'location'    => 'Gaza',
                'status'      => 'active',
            ],
            [
                'server_name' => 'Server B',
                'ip_address'  => '192.168.1.11',
                'location'    => 'Deir al-Balah',
                'status'      => 'inactive',
            ],
            [
                'server_name' => 'Server C',
                'ip_address'  => '10.0.0.1',
                'location'    => 'North Gaza',
                'status'      => 'active',
            ],
        ];

        foreach ($servers as $server) {
            Server::create($server);
        }
    }
}
