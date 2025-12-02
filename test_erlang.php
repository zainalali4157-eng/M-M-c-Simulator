<?php

require_once 'vendor/autoload.php';

use App\Services\ErlangCService;

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Testing ErlangCService dengan rumus yang benar...\n";

$service = new ErlangCService();

// Test dengan parameter yang sama seperti simulasi
$lambda = 2.0;
$mu = 3.0;
$c = 1;

$result = $service->calculateErlangC($lambda, $mu, $c);

echo "Parameter: λ=$lambda, μ=$mu, c=$c\n";
echo "ρ (utilization) = λ/(c×μ) = $lambda/(" . ($c * $mu) . ") = " . number_format($result['rho'], 4) . "\n";
echo "P₀ (prob sistem kosong) = " . number_format($result['p0'], 6) . "\n";
echo "Pbusy (Erlang-C) = " . number_format($result['erlang_c_probability'], 6) . "\n";
echo "Lq (panjang antrian rata-rata) = " . number_format($result['average_queue_length'], 4) . "\n";
echo "L (panjang sistem rata-rata) = " . number_format($result['average_system_length'], 4) . "\n";
echo "Wq (waktu tunggu rata-rata) = " . number_format($result['average_waiting_time'], 4) . "\n";
echo "W (waktu sistem rata-rata) = " . number_format($result['average_system_time'], 4) . "\n";
echo "Throughput = " . number_format($result['throughput'], 4) . "\n";

// Verifikasi rumus secara manual
$rho = $lambda / ($c * $mu);
echo "\n=== Verifikasi Manual ===\n";
echo "ρ = $rho\n";

// Hitung P0 secara manual
$a = $lambda / $mu;
$sum = 0;
for ($k = 0; $k < $c; $k++) {
    $sum += pow($a, $k) / factorial($k);
}
$sum += (pow($a, $c) / factorial($c)) * (1 / (1 - $rho));
$p0_manual = 1 / $sum;
echo "P₀ manual = $p0_manual (vs " . $result['p0'] . ")\n";

// Hitung Lq secara manual
$lq_manual = (pow($a, $c) * $rho / (factorial($c) * pow(1 - $rho, 2))) * $p0_manual;
echo "Lq manual = $lq_manual (vs " . $result['average_queue_length'] . ")\n";

function factorial($n)
{
    if ($n <= 1) return 1;
    $result = 1;
    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}
