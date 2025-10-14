<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function register(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'specialization' => 'required|string',
            'status' => 'required|string',

        ]);
        $doctor = Doctor::create([
            'name' => $data['name'],
            'specialization' => $data['specialization'],
            'status' => $data['status'],
        ]);
        return response()->json([
            'message' => 'Doctor created successfully',
            'doctor' => $doctor
        ],201);
    }

    public function doctorCount(): \Illuminate\Http\JsonResponse
    {
        $doctorCount = DB::table('doctors')->count();
        return response()->json([
            'doctorCount' => $doctorCount
        ]);
    }

    public function allDoctors(): \Illuminate\Http\JsonResponse
    {
        $doctors = DB::table('doctors')->get();
        return response()->json([
            'doctors' => $doctors
        ]);

    }

    public function show($doctorID): \Illuminate\Http\JsonResponse
    {
        $doctor = DB::table('doctors')->where('id', $doctorID)->get();
        return response()->json([
            'doctor' => $doctor
        ]);


    }



}
