<?php

namespace App\Services;

class AppointmentQueue
{
    private $queue = [];

    public function enqueue($appointment)
    {
        $this->queue[] = $appointment;
    }

    public function dequeue()
    {
        return array_shift($this->queue);
    }

    public function isEmpty(): bool
    {
        return empty($this->queue);
    }

    public function all(): array
    {
        return $this->queue;
    }
}
