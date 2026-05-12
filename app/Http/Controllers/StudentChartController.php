<?php

namespace App\Http\Controllers;

use App\Models\Student;

class StudentChartController extends Controller
{
    public function index()
    {
        $data = Student::selectRaw('angkatan, COUNT(*) as total')
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'asc')
            ->get();

        $labels = $data->pluck('angkatan')->toArray();
        $totals = $data->pluck('total')->toArray();

        return view('chart.mahasiswa', compact('labels', 'totals'));
    }
}