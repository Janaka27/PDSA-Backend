<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
//use App\Structure\AppointmentPriorityQueue;
use Illuminate\Http\Request;

use App\Services\AppointmentQueue;
use App\Services\AppointmentPriorityQueue;
use Illuminate\Support\Facades\DB;


class AppointmentController extends Controller
{
//    private static $queue;
//
//    public function __construct()
//    {
//        if (!self::$queue) {
//            self::$queue = new AppointmentPriorityQueue();
//        }
//    }
//
//
//
//
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $priority = match (strtolower($request->situation)) {
            'emergency' => 3,
            'serious' => 2,
            default => 1,
        };

        // Add to MySQL (real data)
        $appointment = Appointment::create([
            'doctor_id' => $request->doctor_id,
            'patient_id' => $request->patient_id,
            'specialization' => $request->specialization,
            'time' => $request->time,
            'situation' => $request->situation,
            'priority' => $priority,
            'status' => 'waiting',
        ]);


        return response()->json([
            'message' => 'Appointment added successfully',
            'saved_in_db' => $appointment,
            //'current_queue' => $queue,
        ]);
    }

    public function getQueue( $doctorID): \Illuminate\Http\JsonResponse
    {
        $queue = new AppointmentQueue();
        $priorityQueue = new AppointmentPriorityQueue();
        $appointmentData = DB::table('appointments')
            ->where('doctor_id', $doctorID)
            ->where('status', 'waiting')
            ->orderBy('created_at')->get();
        foreach ($appointmentData as $appointment) {
            $queue->enqueue($appointment);
        }

        while (!$queue->isEmpty()) {
            $appt = $queue->dequeue();
            $priorityQueue->enqueue($appt, $appt->priority);
        }



        return response()->json([
            'queue' => $queue->all(),
            'priority Queue' => $priorityQueue->toArray(),

        ]);

    }

    public function queueSize($doctorID): \Illuminate\Http\JsonResponse
    {
        // Instead of calling getQueue() which returns JSON, repeat the queue logic here
        $priorityQueue = new AppointmentPriorityQueue();

        $appointmentData = DB::table('appointments')
            ->where('doctor_id', $doctorID)
            ->where('status', 'waiting')
            ->orderBy('created_at')
            ->get();

        $queue = new AppointmentQueue();
        foreach ($appointmentData as $appointment) {
            $queue->enqueue($appointment);
        }

        while (!$queue->isEmpty()) {
            $appt = $queue->dequeue();
            $priorityQueue->enqueue($appt, $appt->priority);
        }

        $priorityQueueSize = count($priorityQueue->toArray());

        return response()->json([
            "queue size of Doctor $doctorID" => $priorityQueueSize,
        ]);
    }

    public function estimatedTime($doctorID): \Illuminate\Http\JsonResponse
    {
        $timeEstimatedForSingleAppointment = 15; // minutes per appointment

        $appointmentData = DB::table('appointments')
            ->where('doctor_id', $doctorID)
            ->where('status', 'waiting')
            ->orderBy('created_at')
            ->get();

        $queue = new AppointmentQueue();
        foreach ($appointmentData as $appointment) {
            $queue->enqueue($appointment);
        }

        $queueSize = count($queue->all());

        $fullTime = $queueSize * $timeEstimatedForSingleAppointment;

        $hours = floor($fullTime / 60);
        $minutes = $fullTime % 60;
        
        if ($hours > 0 && $minutes > 0) {
            $formattedTime = "{$hours}h {$minutes}m";
        } elseif ($hours > 0) {
            $formattedTime = "{$hours}h";
        } else {
            $formattedTime = "{$minutes}m";
        }

        return response()->json([
            'doctor_id' => $doctorID,
            'waiting_patients' => $queueSize,
            'estimated_time_minutes' => $fullTime,
            'estimated_time_formatted' => $formattedTime,
        ]);
    }





}
