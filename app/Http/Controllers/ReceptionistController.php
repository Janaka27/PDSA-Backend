<?php

namespace App\Http\Controllers;

use App\Services\AppointmentPriorityQueue;
use App\Services\AppointmentQueue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ReceptionistController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = DB::table('admin')->where('username', $credentials['username'])->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Correct password check
        if (!Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid password'
            ], 401);
        }

        return response()->json([
            'message' => 'Login success',
            'user' => $user,
        ]);
    }

    public function changeDoctorStatus($doctorID): \Illuminate\Http\JsonResponse
    {

        DB::table('doctors')->where('id', $doctorID)->update(['status' => 'unavailable']);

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

        $speciality = $appointmentData->isNotEmpty() ? $appointmentData[0]->specialization : null;

        $substitutedDoctorID = DB::table('doctors')
            ->where('specialization', $speciality)
            ->where('status', 'arrived')
            ->first();

        $Sub_queue = new AppointmentQueue();
        $sub_priorityQueue = new AppointmentPriorityQueue();

        //New doctors queue
        $appointmentDataOfSubDoc = DB::table('appointments')
            ->where('doctor_id', $substitutedDoctorID->id)
            ->where('status', 'waiting')
            ->orderBy('created_at')->get();
        foreach ($appointmentDataOfSubDoc as $appointment) {
            $Sub_queue->enqueue($appointment);
        }

        //New doctors priority queue
        while (!$Sub_queue->isEmpty()) {
            $appt = $Sub_queue->dequeue();
            $sub_priorityQueue->enqueue($appt, $appt->priority);
        }

        //merge 2 queues

        while (!$priorityQueue->isEmpty()) {
            $appt = $priorityQueue->dequeue();
            $sub_priorityQueue->enqueue($appt, $appt->priority);
        }



        return response()->json([
            'message' => 'Appointment status updated',
            //'appointments' => $appointmentData,
            'speciality' => $speciality,
            'new Doctor ID' => $substitutedDoctorID,
            'new doctors queue' =>$sub_priorityQueue->toArray(),
            'new queue for new doctor' => $sub_priorityQueue->toArray(),
            'queue' => $queue->all(),
            'priority Queue' => $priorityQueue->toArray(),
        ]);

    }

}

