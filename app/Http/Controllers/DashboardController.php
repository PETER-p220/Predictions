<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Alert;
use App\Models\Grade;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'averagePerformance' => Grade::avg('score'),
            'atRiskStudents' => Student::whereHas('grades', function($query) {
                $query->where('score', '<', 40);
            })->count(),
            'alerts' => Alert::latest()->take(5)->get(),
            'performanceData' => $this->getPerformanceData(),
            'subjectData' => $this->getSubjectData(),
        ];

        return view('dashboard', $data);
    }

    private function getPerformanceData()
    {
        $labels = ['Term 1', 'Term 2', 'Term 3'];
        $datasets = [
            [
                'label' => 'Average Performance',
                'data' => Grade::selectRaw('AVG(score) as average')
                    ->groupBy('term')
                    ->pluck('average')
                    ->toArray(),
                'borderColor' => '#3b82f6',
                'tension' => 0.1
            ]
        ];

        return [
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }

    private function getSubjectData()
    {
        $subjects = Grade::with('subject')
            ->selectRaw('subject_id, AVG(score) as average')
            ->groupBy('subject_id')
            ->get();

        return [
            'labels' => $subjects->pluck('subject.name'),
            'datasets' => [
                [
                    'label' => 'Average Score',
                    'data' => $subjects->pluck('average'),
                    'backgroundColor' => '#3b82f6'
                ]
            ]
        ];
    }
}