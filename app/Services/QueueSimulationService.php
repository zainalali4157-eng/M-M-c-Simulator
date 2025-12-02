<?php

namespace App\Services;

class QueueSimulationService
{
    // Simulation parameters
    private $lambda; // arrival rate
    private $mu; // service rate
    private $c; // number of servers
    private $duration; // simulation duration
    private $replications; // number of replications

    // Simulation state
    private $currentTime;
    private $serverBusyCount; // number of busy servers
    private $queueLength; // current queue length
    private $eventQueue; // priority queue for events

    // Statistics
    private $totalWaitingTime; // total waiting time for all customers
    private $totalServiceTime; // total service time
    private $totalQueueTime; // area under queue length curve
    private $totalServerBusyTime; // area under server busy curve
    private $lastEventTime; // time of last event
    private $departureCount; // number of completed services
    private $arrivalCount; // number of arrivals
    private $customersInQueue; // array to track customers in queue with arrival times
    private $waitingTimes; // array to store individual waiting times
    private $queueLengthOverTime; // array to store queue length at each event

    // Event types
    const ARRIVAL = 'ARRIVAL';
    const DEPARTURE = 'DEPARTURE';

    public function __construct()
    {
        $this->reset();
    }

    /**
     * Run simulation with given parameters
     */
    public function runSimulation($lambda, $mu, $c, $duration, $replications = 1)
    {
        $this->lambda = $lambda;
        $this->mu = $mu;
        $this->c = $c;
        $this->duration = $duration;
        $this->replications = $replications;

        $results = [];

        for ($rep = 1; $rep <= $this->replications; $rep++) {
            $this->reset();
            $this->initialize();

            while ($this->currentTime < $this->duration && !empty($this->eventQueue)) {
                $this->processNextEvent();
            }

            // Final statistics update at the end of simulation
            $this->updateStatistics();

            $results[] = $this->calculateStatistics();
        }

        // Return average across replications if multiple replications
        if ($this->replications > 1) {
            return $this->averageResults($results);
        }

        return $results[0];
    }

    /**
     * Reset simulation state
     */
    private function reset()
    {
        $this->currentTime = 0;
        $this->serverBusyCount = 0;
        $this->queueLength = 0;
        $this->eventQueue = [];
        $this->totalWaitingTime = 0;
        $this->totalServiceTime = 0;
        $this->totalQueueTime = 0;
        $this->totalServerBusyTime = 0;
        $this->lastEventTime = 0;
        $this->departureCount = 0;
        $this->arrivalCount = 0;
        $this->customersInQueue = [];
        $this->waitingTimes = [];
        $this->queueLengthOverTime = [];
    }

    /**
     * Initialize simulation
     */
    private function initialize()
    {
        // Schedule first arrival
        $this->scheduleEvent(self::ARRIVAL, $this->generateInterarrival());
    }

    /**
     * Process next event from event queue
     */
    private function processNextEvent()
    {
        if (empty($this->eventQueue)) {
            return;
        }

        // Sort events by time (priority queue)
        usort($this->eventQueue, function ($a, $b) {
            return $a['time'] <=> $b['time'];
        });

        $event = array_shift($this->eventQueue);
        $this->currentTime = $event['time'];

        if ($event['type'] === self::ARRIVAL) {
            $this->processArrival();
        } elseif ($event['type'] === self::DEPARTURE) {
            $this->processDeparture($event['serverId']);
        }
    }

    /**
     * Process arrival event
     */
    private function processArrival()
    {
        $this->arrivalCount++;

        // Check for available server
        if ($this->serverBusyCount < $this->c) {
            // Server available, start service immediately
            $this->serverBusyCount++;
            $serviceTime = $this->generateServiceTime();
            $this->totalServiceTime += $serviceTime;
            $this->scheduleEvent(self::DEPARTURE, $this->currentTime + $serviceTime, $this->serverBusyCount - 1);
        } else {
            // All servers busy, join queue
            $this->queueLength++;
            $this->customersInQueue[] = $this->currentTime; // Track arrival time in queue
        }

        // Schedule next arrival
        $this->scheduleEvent(self::ARRIVAL, $this->currentTime + $this->generateInterarrival());
    }

    /**
     * Process departure event
     */
    private function processDeparture($serverId)
    {
        $this->departureCount++;

        if ($this->queueLength > 0) {
            // Serve next customer from queue
            $this->queueLength--;

            // Calculate waiting time for the customer being served
            if (!empty($this->customersInQueue)) {
                $arrivalTime = array_shift($this->customersInQueue);
                $waitingTime = $this->currentTime - $arrivalTime;
                $this->totalWaitingTime += $waitingTime;
                $this->waitingTimes[] = $waitingTime; // Store individual waiting time
            }

            // Start service for the queued customer
            $serviceTime = $this->generateServiceTime();
            $this->totalServiceTime += $serviceTime;
            $this->scheduleEvent(self::DEPARTURE, $this->currentTime + $serviceTime, $serverId);
        } else {
            // No customers waiting, server becomes idle
            $this->serverBusyCount--;
        }

        // Update statistics after processing departure
        $this->updateStatistics();
    }

    /**
     * Schedule an event
     */
    private function scheduleEvent($type, $time, $serverId = null)
    {
        if ($time <= $this->duration) {
            $this->eventQueue[] = [
                'type' => $type,
                'time' => $time,
                'serverId' => $serverId
            ];
        }
    }

    /**
     * Update area statistics
     */
    private function updateStatistics()
    {
        $timeDiff = $this->currentTime - $this->lastEventTime;

        // Update area under queue length curve (Lq)
        $this->totalQueueTime += $this->queueLength * $timeDiff;

        // Update area under server busy curve
        $this->totalServerBusyTime += $this->serverBusyCount * $timeDiff;

        // Record queue length at this time step
        $this->queueLengthOverTime[] = [
            'time' => $this->currentTime,
            'queueLength' => $this->queueLength
        ];

        $this->lastEventTime = $this->currentTime;
    }

    /**
     * Calculate final statistics
     */
    private function calculateStatistics()
    {
        $avgQueueLength = $this->totalQueueTime / $this->duration; // Lq
        $avgWaitingTime = $this->totalWaitingTime / max($this->departureCount, 1); // Wq
        $utilization = $this->totalServerBusyTime / ($this->c * $this->duration); // ρ
        $throughput = $this->departureCount / $this->duration; // λ_eff

        // Calculate system length using Little's Law: L = λ × W
        $systemLength = $throughput * ($avgWaitingTime + (1 / $this->mu));

        return [
            'average_queue_length' => round($avgQueueLength, 4),
            'average_waiting_time' => round($avgWaitingTime, 4),
            'average_system_length' => round($systemLength, 4),
            'average_system_time' => round($avgWaitingTime + (1 / $this->mu), 4),
            'utilization' => round($utilization, 4),
            'throughput' => round($throughput, 4),
            'total_departures' => $this->departureCount,
            'total_arrivals' => $this->arrivalCount,
            'waiting_times' => $this->waitingTimes,
            'queueLengthOverTime' => $this->queueLengthOverTime
        ];
    }

    /**
     * Average results across replications
     */
    private function averageResults($results)
    {
        $averaged = [];
        $count = count($results);

        foreach ($results[0] as $key => $value) {
            if ($key === 'waiting_times') {
                // Combine all waiting_times arrays from replications
                $allWaitingTimes = [];
                foreach ($results as $result) {
                    if (isset($result[$key]) && is_array($result[$key])) {
                        $allWaitingTimes = array_merge($allWaitingTimes, $result[$key]);
                    }
                }
                $averaged[$key] = $allWaitingTimes;
            } elseif ($key === 'queueLengthOverTime') {
                // For queueLengthOverTime, we can take from the first replication or average if needed
                // Since it's time-series data, taking from first replication is fine
                $averaged[$key] = $results[0][$key] ?? [];
            } elseif (is_numeric($value)) {
                $sum = 0;
                foreach ($results as $result) {
                    $sum += $result[$key];
                }
                $averaged[$key] = round($sum / $count, 4);
            } else {
                $averaged[$key] = $value;
            }
        }

        return $averaged;
    }

    /**
     * Generate interarrival time (exponential distribution)
     */
    private function generateInterarrival()
    {
        return -log(mt_rand() / mt_getrandmax()) / $this->lambda;
    }

    /**
     * Generate service time (exponential distribution)
     */
    private function generateServiceTime()
    {
        return -log(mt_rand() / mt_getrandmax()) / $this->mu;
    }
}
