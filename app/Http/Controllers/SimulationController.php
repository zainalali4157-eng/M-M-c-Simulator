<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimulationRequest;
use App\Services\QueueSimulationService;
use App\Services\ErlangCService;

class SimulationController extends Controller
{
    protected $simulationService;
    protected $erlangCService;

    public function __construct(QueueSimulationService $simulationService, ErlangCService $erlangCService)
    {
        $this->simulationService = $simulationService;
        $this->erlangCService = $erlangCService;
    }

    public function showForm()
    {
        return view('simulation');
    }

    public function runSimulation(SimulationRequest $request)
    {
        $validated = $request->validated();

        // Run MMC simulation
        $simulationResults = $this->simulationService->runSimulation(
            $validated['lambda'],
            $validated['mu'],
            $validated['c'],
            $validated['duration'],
            $validated['replications'] ?? 1
        );

        // Calculate Erlang-C analytical results
        $erlangCResults = $this->erlangCService->calculateErlangC(
            $validated['lambda'],
            $validated['mu'],
            $validated['c']
        );

        // Validate simulation results against Erlang-C
        $validation = $this->validateSimulationResults($simulationResults, $erlangCResults, $validated);

        return view('results', [
            'results' => $simulationResults,
            'erlangC' => $erlangCResults,
            'parameters' => $validated,
            'waiting_times' => $simulationResults['waiting_times'] ?? [],
            'queueLengthOverTime' => $simulationResults['queueLengthOverTime'] ?? [],
            'validation' => $validation
        ]);
    }

    /**
     * Validate simulation results against Erlang-C analytical results
     */
    private function validateSimulationResults($simulationResults, $erlangCResults, $parameters)
    {
        $validation = [
            'is_valid' => true,
            'message' => 'Simulasi akurat dengan hasil Erlang-C',
            'differences' => [],
            'accuracy_level' => 'Tinggi'
        ];

        // Check if Erlang-C is valid (system stable)
        if (!$erlangCResults) {
            $validation['is_valid'] = false;
            $validation['message'] = 'Sistem tidak stabil (ρ ≥ 1) - Erlang-C tidak berlaku, hanya hasil simulasi yang valid';
            $validation['accuracy_level'] = 'N/A';
            return $validation;
        }

        $tolerance = 0.10; // 10% tolerance for validation
        $significantDifferences = 0;

        // Compare key metrics
        $metrics = [
            'average_queue_length' => 'Panjang Antrian Rata-rata (Lq)',
            'average_waiting_time' => 'Waktu Tunggu Rata-rata (Wq)',
            'utilization' => 'Utilisasi Server (ρ)',
            'average_system_length' => 'Rata-rata Sistem (L)',
            'average_system_time' => 'Waktu Sistem (W)'
        ];

        foreach ($metrics as $key => $label) {
            $simValue = $simulationResults[$key] ?? 0;
            $erlangValue = $erlangCResults[$key] ?? 0;

            if ($erlangValue != 0) {
                $difference = abs($simValue - $erlangValue);
                $percentageDiff = ($difference / $erlangValue) * 100;

                $validation['differences'][$key] = [
                    'label' => $label,
                    'simulation' => round($simValue, 4),
                    'erlang_c' => round($erlangValue, 4),
                    'difference' => round($difference, 4),
                    'percentage' => round($percentageDiff, 2),
                    'within_tolerance' => $percentageDiff <= ($tolerance * 100)
                ];

                if (!$validation['differences'][$key]['within_tolerance']) {
                    $significantDifferences++;
                }
            }
        }

        // Determine overall accuracy
        if ($significantDifferences == 0) {
            $validation['accuracy_level'] = 'Tinggi';
            $validation['message'] = 'Simulasi sangat akurat dengan hasil Erlang-C';
        } elseif ($significantDifferences <= 2) {
            $validation['accuracy_level'] = 'Sedang';
            $validation['message'] = 'Simulasi cukup akurat dengan hasil Erlang-C, beberapa perbedaan kecil';
        } else {
            $validation['is_valid'] = false;
            $validation['accuracy_level'] = 'Rendah';
            $validation['message'] = 'Simulasi memiliki perbedaan signifikan dengan hasil Erlang-C, perlu perbaikan';
        }

        return $validation;
    }
}
