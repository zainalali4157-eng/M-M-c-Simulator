<?php

require_once 'vendor/autoload.php';

use App\Services\QueueSimulationService;

$service = new QueueSimulationService();

$result = $service->runSimulation(14.8, 5, 3, 1000, 1);

echo 'queueLengthOverTime count: ' . count($result['queueLengthOverTime']) . PHP_EOL;
echo 'First few points:' . PHP_EOL;
for ($i = 0; $i < min(5, count($result['queueLengthOverTime'])); $i++) {
    echo 'Time: ' . $result['queueLengthOverTime'][$i]['time'] . ', Queue: ' . $result['queueLengthOverTime'][$i]['queueLength'] . PHP_EOL;
}
