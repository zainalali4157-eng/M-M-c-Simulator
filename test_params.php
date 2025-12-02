<?php

require_once 'vendor/autoload.php';

use App\Services\QueueSimulationService;

$service = new QueueSimulationService();

try {
    echo "Testing simulation with parameters: λ=14.8, μ=5, c=3, T=100000, N=30\n";
    $result = $service->runSimulation(14.8, 5, 3, 100000, 30);

    echo "Simulation completed successfully!\n";
    echo "Average queue length: " . $result['average_queue_length'] . "\n";
    echo "Average waiting time: " . $result['average_waiting_time'] . "\n";
    echo "Utilization: " . $result['utilization'] . "\n";
    echo "Throughput: " . $result['throughput'] . "\n";
    echo "Total departures: " . $result['total_departures'] . "\n";
    echo "Total arrivals: " . $result['total_arrivals'] . "\n";

    if (isset($result['waiting_times'])) {
        echo "Number of waiting time samples: " . count($result['waiting_times']) . "\n";
    }

    if (isset($result['queueLengthOverTime'])) {
        echo "Number of queue length data points: " . count($result['queueLengthOverTime']) . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
