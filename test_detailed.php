<?php

require_once 'vendor/autoload.php';

use App\Services\QueueSimulationService;
use App\Services\ErlangCService;

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TESTING DETAILED SIMULATION ANALYSIS ===\n\n";

// Parameter yang bermasalah - gunakan ρ < 1 untuk Erlang-C
$lambda = 4.0; // Changed from 5.0 to 4.0 to make ρ = 0.8
$mu = 5.0;
$c = 1;
$duration = 1000;
$replications = 5;

// Test dengan parameter asli yang bermasalah (ρ = 1)
echo "=== TESTING ORIGINAL PROBLEMATIC PARAMETERS (ρ = 1) ===\n";
$lambda_orig = 5.0;
$mu_orig = 5.0;
$c_orig = 1;

$simService_orig = new QueueSimulationService();
$simResult_orig = $simService_orig->runSimulation($lambda_orig, $mu_orig, $c_orig, $duration, $replications);

echo "Original Parameters: λ=$lambda_orig, μ=$mu_orig, c=$c_orig\n";
echo "Simulation Results:\n";
echo "Average Queue Length (Lq): " . $simResult_orig['average_queue_length'] . "\n";
echo "Average Waiting Time (Wq): " . $simResult_orig['average_waiting_time'] . "\n";
echo "Utilization (ρ): " . $simResult_orig['utilization'] . "\n";
echo "Throughput: " . $simResult_orig['throughput'] . "\n";
echo "Total Arrivals: " . $simResult_orig['total_arrivals'] . "\n";
echo "Total Departures: " . $simResult_orig['total_departures'] . "\n";
echo "Arrival Rate (λ_eff): " . ($simResult_orig['total_arrivals'] / $duration) . "\n";

$sim_L_orig = $simResult_orig['average_queue_length'] + ($simResult_orig['utilization'] * $c_orig);
$sim_W_orig = $simResult_orig['average_waiting_time'] + (1 / $mu_orig);

echo "\nLittle's Law Check (Original):\n";
echo "L_sim = " . $sim_L_orig . ", λ × W_sim = " . ($simResult_orig['throughput'] * $sim_W_orig) . "\n";

$expected_customers_orig = $simResult_orig['total_arrivals'] - $simResult_orig['total_departures'];
echo "\nMissing Customers Analysis (Original):\n";
echo "Arrivals: " . $simResult_orig['total_arrivals'] . "\n";
echo "Departures: " . $simResult_orig['total_departures'] . "\n";
echo "Still in system: " . $expected_customers_orig . "\n";
echo "Average in system (L): " . $sim_L_orig . "\n";
echo "Discrepancy: " . ($expected_customers_orig - $sim_L_orig) . "\n\n";

echo "Parameter: λ=$lambda, μ=$mu, c=$c, duration=$duration, replications=$replications\n\n";

// Jalankan simulasi
$simService = new QueueSimulationService();
$simResult = $simService->runSimulation($lambda, $mu, $c, $duration, $replications);

// Jalankan Erlang-C
$erlangService = new ErlangCService();
$erlangResult = $erlangService->calculateErlangC($lambda, $mu, $c);

if ($erlangResult === null) {
    echo "Erlang-C calculation failed (system unstable: ρ >= 1)\n";
    exit(1);
}

echo "=== SIMULATION RESULTS ===\n";
echo "Average Queue Length (Lq): " . $simResult['average_queue_length'] . "\n";
echo "Average Waiting Time (Wq): " . $simResult['average_waiting_time'] . "\n";
echo "Utilization (ρ): " . $simResult['utilization'] . "\n";
echo "Throughput: " . $simResult['throughput'] . "\n";
echo "Total Arrivals: " . $simResult['total_arrivals'] . "\n";
echo "Total Departures: " . $simResult['total_departures'] . "\n";
echo "Arrival Rate (λ_eff): " . ($simResult['total_arrivals'] / $duration) . "\n";

echo "\n=== ERLANG-C RESULTS ===\n";
echo "Average Queue Length (Lq): " . $erlangResult['average_queue_length'] . "\n";
echo "Average Waiting Time (Wq): " . $erlangResult['average_waiting_time'] . "\n";
echo "Utilization (ρ): " . $erlangResult['rho'] . "\n";
echo "Throughput: " . $erlangResult['throughput'] . "\n";

echo "\n=== ANALYSIS ===\n";

// Little's Law Check
$sim_L = $simResult['average_queue_length'] + ($simResult['utilization'] * $c);
$sim_W = $simResult['average_waiting_time'] + (1 / $mu);
$erlang_L = $erlangResult['average_system_length'];
$erlang_W = $erlangResult['average_system_time'];

echo "Little's Law - Simulation: L = λ × W\n";
echo "L_sim = " . $sim_L . ", λ × W_sim = " . ($simResult['throughput'] * $sim_W) . "\n";
echo "L_erlang = " . $erlang_L . ", λ × W_erlang = " . ($erlangResult['throughput'] * $erlang_W) . "\n";

echo "\nQueue Length Details:\n";
echo "Simulation Lq: " . $simResult['average_queue_length'] . "\n";
echo "Erlang-C Lq: " . $erlangResult['average_queue_length'] . "\n";
echo "Error: " . abs($simResult['average_queue_length'] - $erlangResult['average_queue_length']) / $erlangResult['average_queue_length'] * 100 . "%\n";

echo "\nWaiting Time Details:\n";
echo "Simulation Wq: " . $simResult['average_waiting_time'] . "\n";
echo "Erlang-C Wq: " . $erlangResult['average_waiting_time'] . "\n";
echo "Error: " . abs($simResult['average_waiting_time'] - $erlangResult['average_waiting_time']) / $erlangResult['average_waiting_time'] * 100 . "%\n";

echo "\nSystem Length Details:\n";
echo "Simulation L: " . $sim_L . "\n";
echo "Erlang-C L: " . $erlang_L . "\n";
echo "Error: " . abs($sim_L - $erlang_L) / $erlang_L * 100 . "%\n";

echo "\nThroughput vs Arrival Rate:\n";
echo "Throughput: " . $simResult['throughput'] . "\n";
echo "Arrival Rate: " . ($simResult['total_arrivals'] / $duration) . "\n";
echo "Difference: " . abs($simResult['throughput'] - ($simResult['total_arrivals'] / $duration)) . "\n";

echo "\n=== MISSING CUSTOMERS ANALYSIS ===\n";
$expected_customers = $simResult['total_arrivals'] - $simResult['total_departures'];
echo "Arrivals: " . $simResult['total_arrivals'] . "\n";
echo "Departures: " . $simResult['total_departures'] . "\n";
echo "Still in system: " . $expected_customers . "\n";
echo "Average in system (L): " . $sim_L . "\n";
echo "Discrepancy: " . ($expected_customers - $sim_L) . "\n";
