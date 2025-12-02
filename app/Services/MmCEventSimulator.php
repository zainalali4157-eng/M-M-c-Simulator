<?php

namespace App\Services;

class MmCEventSimulator
{
    private $lambda; // arrival rate
    private $mu; // service rate
    private $c; // number of servers
    private $duration; // simulation duration
    private $replications; // number of replications

    private $servers = []; // server status: 0=idle, 1=busy
    private $queue = []; // queue of customers
    private $eventList = []; // future event list
    private $currentTime = 0;

    // Statistics
    private $totalArrivals = 0;
    private $totalDepartures = 0;
    private $totalWaitingTime = 0;
    private $totalServiceTime = 0;
    private $areaUnderQueueLength = 0;
    private $areaUnderServerBusy = 0;
    private $lastEventTime = 0;

    public function runMultiple($lambda, $mu, $c, $duration, $replications = 1)
    {
        $this->lambda = $lambda;
        $this->mu = $mu;
        $this->c = $c;
        $this->duration = $duration;
        $this->replications = $replications;

        // Initialize servers
        $this->servers = array_fill(0, $c, 0);

        $results = [];

        for ($rep = 1; $rep <= $this->replications; $rep++) {
            $this->resetSimulation();
            $this->initializeSimulation();

            while ($this->currentTime < $this->duration) {
                $this->processNextEvent();
            }

            $results[] = $this->calculateStatistics();
        }

        // Return average across replications if multiple replications
        if ($this->replications > 1) {
            return $this->averageResults($results);
        }

        return $results[0];
    }

    private function resetSimulation()
    {
        $this->servers = array_fill(0, $this->c, 0);
        $this->queue = [];
        $this->eventList = [];
        $this->currentTime = 0;
        $this->totalArrivals = 0;
        $this->totalDepartures = 0;
        $this->totalWaitingTime = 0;
        $this->totalServiceTime = 0;
        $this->areaUnderQueueLength = 0;
        $this->areaUnderServerBusy = 0;
        $this->lastEventTime = 0;
    }

    private function initializeSimulation()
    {
        // Schedule first arrival
        $this->scheduleEvent('arrival', $this->exponentialRandom($this->lambda));
    }

    private function processNextEvent()
    {
        if (empty($this->eventList)) {
            return;
        }

        // Sort events by time
        usort($this->eventList, function ($a, $b) {
            return $a['time'] <=> $b['time'];
        });

        $event = array_shift($this->eventList);
        $this->currentTime = $event['time'];

        // Update statistics
        $this->updateStatistics();

        if ($event['type'] === 'arrival') {
            $this->processArrival();
        } elseif ($event['type'] === 'departure') {
            $this->processDeparture($event['serverId']);
        }
    }

    private function processArrival()
    {
        $this->totalArrivals++;

        // Check for available server
        $availableServer = $this->findAvailableServer();

        if ($availableServer !== null) {
            // Server available, start service
            $this->servers[$availableServer] = 1;
            $serviceTime = $this->exponentialRandom($this->mu);
            $this->totalServiceTime += $serviceTime;
            $this->scheduleEvent('departure', $this->currentTime + $serviceTime, $availableServer);
        } else {
            // All servers busy, join queue
            $this->queue[] = [
                'arrivalTime' => $this->currentTime,
                'serviceTime' => $this->exponentialRandom($this->mu)
            ];
        }

        // Schedule next arrival
        $this->scheduleEvent('arrival', $this->currentTime + $this->exponentialRandom($this->lambda));
    }

    private function processDeparture($serverId)
    {
        $this->totalDepartures++;

        if (!empty($this->queue)) {
            // Serve next customer from queue
            $customer = array_shift($this->queue);
            $waitingTime = $this->currentTime - $customer['arrivalTime'];
            $this->totalWaitingTime += $waitingTime;

            // Start service for this customer
            $this->totalServiceTime += $customer['serviceTime'];
            $this->scheduleEvent('departure', $this->currentTime + $customer['serviceTime'], $serverId);
        } else {
            // No customers waiting, server becomes idle
            $this->servers[$serverId] = 0;
        }
    }

    private function findAvailableServer()
    {
        for ($i = 0; $i < $this->c; $i++) {
            if ($this->servers[$i] === 0) {
                return $i;
            }
        }
        return null;
    }

    private function scheduleEvent($type, $time, $serverId = null)
    {
        if ($time <= $this->duration) {
            $this->eventList[] = [
                'type' => $type,
                'time' => $time,
                'serverId' => $serverId
            ];
        }
    }

    private function updateStatistics()
    {
        $timeDiff = $this->currentTime - $this->lastEventTime;

        // Update area under queue length curve
        $this->areaUnderQueueLength += count($this->queue) * $timeDiff;

        // Update area under server busy curve
        $busyServers = array_sum($this->servers);
        $this->areaUnderServerBusy += $busyServers * $timeDiff;

        $this->lastEventTime = $this->currentTime;
    }

    private function calculateStatistics()
    {
        $avgQueueLength = $this->areaUnderQueueLength / $this->duration;
        $avgWaitingTime = $this->totalWaitingTime / max($this->totalDepartures, 1);
        $utilization = $this->areaUnderServerBusy / ($this->c * $this->duration);
        $throughput = $this->totalDepartures / $this->duration;

        return [
            'average_queue_length' => round($avgQueueLength, 4),
            'average_waiting_time' => round($avgWaitingTime, 4),
            'utilization' => round($utilization, 4),
            'throughput' => round($throughput, 4),
            'total_departures' => $this->totalDepartures,
            'total_arrivals' => $this->totalArrivals
        ];
    }

    private function averageResults($results)
    {
        $averaged = [];
        $count = count($results);

        foreach ($results[0] as $key => $value) {
            $sum = 0;
            foreach ($results as $result) {
                $sum += $result[$key];
            }
            $averaged[$key] = round($sum / $count, 4);
        }

        return $averaged;
    }

    private function exponentialRandom($rate)
    {
        return -log(mt_rand() / mt_getrandmax()) / $rate;
    }
}
