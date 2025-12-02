<?php

namespace App\Services;

class ErlangCService
{
    public function calculateErlangC($lambda, $mu, $c)
    {
        // 1. Faktor utilisasi (traffic intensity)
        $rho = $lambda / ($c * $mu);

        if ($rho >= 1) {
            // System is unstable, Erlang-C formulas don't apply
            return null;
        }

        // 2. Probabilitas Sistem Kosong (P₀)
        $p0 = $this->calculateP0($lambda, $mu, $c);

        // 8. Probabilitas Semua Server Sibuk (Pbusy) - Erlang-C probability
        $pBusy = $this->calculateErlangCProbability($lambda, $mu, $c, $p0);

        // 4. Jumlah Rata-rata Pelanggan dalam Antrian (Lq)
        // Lq = [ ( (λ/μ)^c × ρ ) / ( c! × (1 - ρ)^2 ) ] × P₀
        $averageQueueLength = (pow($lambda / $mu, $c) * $rho / ($this->factorial($c) * pow(1 - $rho, 2))) * $p0;

        // 5. Jumlah Rata-rata Pelanggan dalam Sistem (L)
        $averageSystemLength = $averageQueueLength + ($lambda / $mu);

        // 6. Waktu Rata-rata dalam Antrian (Wq)
        $averageWaitingTime = $averageQueueLength / $lambda;

        // 7. Waktu Rata-rata dalam Sistem (W)
        $averageSystemTime = $averageSystemLength / $lambda;

        // Server utilization
        $utilization = $rho;

        // Throughput (same as arrival rate in steady state)
        $throughput = $lambda;

        return [
            'average_queue_length' => round($averageQueueLength, 4),
            'average_system_length' => round($averageSystemLength, 4),
            'average_waiting_time' => round($averageWaitingTime, 4),
            'average_system_time' => round($averageSystemTime, 4),
            'utilization' => round($utilization, 4),
            'throughput' => round($throughput, 4),
            'erlang_c_probability' => round($pBusy, 6),
            'p0' => round($p0, 6),
            'rho' => round($rho, 4)
        ];
    }

    private function calculateErlangCProbability($lambda, $mu, $c, $p0)
    {
        $rho = $lambda / ($c * $mu);

        // 8. Probabilitas Semua Server Sibuk (Pbusy)
        // Pbusy = ( (λ/μ)^c / (c! × (1 - ρ)) ) × P₀
        $pBusy = (pow($lambda / $mu, $c) / ($this->factorial($c) * (1 - $rho))) * $p0;

        return $pBusy;
    }

    private function calculateP0($lambda, $mu, $c)
    {
        $rho = $lambda / ($c * $mu);

        // 2. Probabilitas Sistem Kosong (P₀)
        // P₀ = 1 / [ Σ(k=0 to c-1) ( (λ/μ)^k / k! ) + ( (λ/μ)^c / (c! × (1 - ρ)) ) ]
        $sum = 0;
        $a = $lambda / $mu; // offered load per server

        // Sum for k=0 to c-1
        for ($k = 0; $k < $c; $k++) {
            $sum += pow($a, $k) / $this->factorial($k);
        }

        // Add the c term
        $sum += (pow($a, $c) / $this->factorial($c)) * (1 / (1 - $rho));

        return 1 / $sum;
    }

    private function factorial($n)
    {
        if ($n <= 1) {
            return 1;
        }

        $result = 1;
        for ($i = 2; $i <= $n; $i++) {
            $result *= $i;
        }

        return $result;
    }
}
