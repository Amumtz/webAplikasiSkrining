<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection; // Kita pakai Collection

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // Data statis kita, "diterjemahkan" dari React
        $mockStudents = [
            ['id' => 'S001', 'name' => 'Emma Johnson', 'email' => 'emma.j@school.edu', 'phone' => '(555) 123-4567', 'grade' => '10th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-14', 'counselingSessions' => 3, 'status' => 'active'],
            ['id' => 'S002', 'name' => 'Michael Chen', 'email' => 'm.chen@school.edu', 'phone' => '(555) 234-5678', 'grade' => '11th', 'riskLevel' => 'medium', 'lastCheckIn' => '2024-11-13', 'counselingSessions' => 7, 'status' => 'active'],
            ['id' => 'S003', 'name' => 'Sarah Williams', 'email' => 's.williams@school.edu', 'phone' => '(555) 345-6789', 'grade' => '12th', 'riskLevel' => 'high', 'lastCheckIn' => '2024-11-15', 'counselingSessions' => 12, 'status' => 'active'],
            ['id' => 'S004', 'name' => 'James Martinez', 'email' => 'j.martinez@school.edu', 'phone' => '(555) 456-7890', 'grade' => '9th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-12', 'counselingSessions' => 2, 'status' => 'active'],
            ['id' => 'S005', 'name' => 'Olivia Brown', 'email' => 'o.brown@school.edu', 'phone' => '(555) 567-8901', 'grade' => '10th', 'riskLevel' => 'medium', 'lastCheckIn' => '2024-11-14', 'counselingSessions' => 5, 'status' => 'active'],
            ['id' => 'S006', 'name' => 'Daniel Lee', 'email' => 'd.lee@school.edu', 'phone' => '(555) 678-9012', 'grade' => '11th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-11', 'counselingSessions' => 4, 'status' => 'inactive'],
        ];

        // Ubah array biasa jadi "Laravel Collection" agar mudah difilter
        $studentsCollection = new Collection($mockStudents);

        // LOGIKA FILTER (Server-side)
        $filteredStudents = $studentsCollection
            ->when($request->search, function ($collection, $search) {
                return $collection->filter(function ($student) use ($search) {
                    $search = strtolower($search);
                    return str_contains(strtolower($student['name']), $search) ||
                           str_contains(strtolower($student['email']), $search) ||
                           str_contains(strtolower($student['id']), $search);
                });
            })
            ->when($request->risk_filter && $request->risk_filter != 'all', function ($collection, $risk) {
                return $collection->where('riskLevel', $risk);
            })
            ->when($request->grade_filter && $request->grade_filter != 'all', function ($collection, $grade) {
                return $collection->where('grade', $grade);
            });

        // Kirim data ke view
        return view('students.index', [
            'students' => $filteredStudents,
            'totalStudents' => $studentsCollection->count(),
        ]);
    }

    public function show($id)
{
    // Data statis kita (kita copy-paste dari method index)
    // Nanti, ini akan diganti dengan kueri database: Student::find($id)
    $mockStudents = [
        ['id' => 'S001', 'name' => 'Emma Johnson', 'email' => 'emma.j@school.edu', 'phone' => '(555) 123-4567', 'grade' => '10th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-14', 'counselingSessions' => 3, 'status' => 'active'],
        ['id' => 'S002', 'name' => 'Michael Chen', 'email' => 'm.chen@school.edu', 'phone' => '(555) 234-5678', 'grade' => '11th', 'riskLevel' => 'medium', 'lastCheckIn' => '2024-11-13', 'counselingSessions' => 7, 'status' => 'active'],
        ['id' => 'S003', 'name' => 'Sarah Williams', 'email' => 's.williams@school.edu', 'phone' => '(555) 345-6789', 'grade' => '12th', 'riskLevel' => 'high', 'lastCheckIn' => '2024-11-15', 'counselingSessions' => 12, 'status' => 'active'],
        ['id' => 'S004', 'name' => 'James Martinez', 'email' => 'j.martinez@school.edu', 'phone' => '(555) 456-7890', 'grade' => '9th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-12', 'counselingSessions' => 2, 'status' => 'active'],
        ['id' => 'S005', 'name' => 'Olivia Brown', 'email' => 'o.brown@school.edu', 'phone' => '(555) 567-8901', 'grade' => '10th', 'riskLevel' => 'medium', 'lastCheckIn' => '2024-11-14', 'counselingSessions' => 5, 'status' => 'active'],
        ['id' => 'S006', 'name' => 'Daniel Lee', 'email' => 'd.lee@school.edu', 'phone' => '(555) 678-9012', 'grade' => '11th', 'riskLevel' => 'low', 'lastCheckIn' => '2024-11-11', 'counselingSessions' => 4, 'status' => 'inactive'],
    ];

    // Ubah jadi Collection dan cari data berdasarkan ID
    $student = (new \Illuminate\Support\Collection($mockStudents))
        ->firstWhere('id', $id);

    // Jika data tidak ditemukan, lempar error 404
    if (!$student) {
        abort(404);
    }

    // Kirim 1 data student ke view baru
    return view('students.show', [
        'student' => $student
    ]);
}
}