<?php

namespace App\Services;

use SplPriorityQueue;

class AppointmentPriorityQueue extends SplPriorityQueue
{
    // Compare priorities (higher priority first)
    public function compare($priority1, $priority2)
    {
        return $priority1 <=> $priority2;
    }

    public function enqueue($appointment, $priority)
    {
        $this->insert($appointment, $priority);
    }

    public function dequeue()
    {
        return $this->extract();
    }

    public function toArray(): array
    {
        $clone = clone $this;
        $result = [];
        foreach ($clone as $item) {
            $result[] = $item;
        }
        return $result;
    }
}
