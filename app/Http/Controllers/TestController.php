<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\QueueSimulationService;

class TestController extends Controller
{
    public function testQueueData()
    {
        $service = new QueueSimulationService();
        $result = $service->runSimulation(2, 3, 2, 10, 1);

        return response()->json([
            'queueLengthOverTime' => $result['queueLengthOverTime'],
            'count' => count($result['queueLengthOverTime'])
        ]);
    }
}
