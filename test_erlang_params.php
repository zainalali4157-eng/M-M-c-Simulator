<?php

require_once 'app/Services/ErlangCService.php';

$service = new \App\Services\ErlangCService();

// Test with λ=7, μ=3, c=2
$result = $service->calculateErlangC(7, 3, 2);

echo "Erlang-C Results for λ=7, μ=3, c=2:\n";
echo "=====================================\n";
if ($result) {
    print_r($result);
} else {
    echo "System unstable (ρ >= 1)\n";
}

// Let's check ρ = λ/(c*μ) = 7/(2*3) = 7/6 = 1.1667 > 1, so unstable
echo "\nρ = λ/(c*μ) = 7/(2*3) = " . (7 / (2 * 3)) . " > 1, so system is unstable\n";

// Try with different parameters that are stable
echo "\nTrying with λ=5, μ=3, c=2 (ρ = 5/6 = 0.833 < 1):\n";
$result2 = $service->calculateErlangC(5, 3, 2);
if ($result2) {
    print_r($result2);
}
