<?php

require_once 'vendor/autoload.php';

use App\Services\QueueSimulationService;

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing QueueSimulationService...\n";

$service = new QueueSimulationService();
$result = $service->runSimulation(2.0, 3.0, 1, 100);

echo "Simulation completed!\n";
echo "Queue length over time count: " . count($result['queueLengthOverTime']) . "\n";
echo "Average queue length: " . $result['average_queue_length'] . "\n";
echo "Average waiting time: " . $result['average_waiting_time'] . "\n";

if (count($result['queueLengthOverTime']) > 0) {
    echo "First few points:\n";
    for ($i = 0; $i < min(5, count($result['queueLengthOverTime'])); $i++) {
        $point = $result['queueLengthOverTime'][$i];
        echo "Time: " . $point['time'] . ", Queue: " . $point['queueLength'] . "\n";
    }
}
