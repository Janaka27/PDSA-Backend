<?php

namespace App\Structure;

class AppointmentPriorityQueue
{
    private $queue = [];

    // Add new patient according to priority
    public function enqueue($appointment, $priority): void
    {
        $item = ['data' => $appointment, 'priority' => $priority];
        $inserted = false;

        // Insert based on priority (high first)
        for ($i = 0; $i < count($this->queue); $i++) {
            if ($priority > $this->queue[$i]['priority']) {
                array_splice($this->queue, $i, 0, [$item]);
                $inserted = true;
                break;
            }
        }

        if (!$inserted) {
            $this->queue[] = $item; // Add at end if lowest priority
        }
    }

    public function dequeue()
    {
        return $this->isEmpty() ? null : array_shift($this->queue);
    }

    public function peek()
    {
        return $this->isEmpty() ? null : $this->queue[0];
    }

    public function isEmpty()
    {
        return count($this->queue) === 0;
    }

    public function showQueue(): array
    {
        return $this->queue;
    }
}
