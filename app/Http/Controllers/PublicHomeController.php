<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Patient;

class PublicHomeController extends Controller
{
    /**
     * Show the public GreatDoc Clinic homepage.
     *
     * Loads departments and doctors from PostgreSQL — nothing here is hardcoded
     * or sourced from localStorage/mock data.
     */
    public function index()
    {
        $departments = Department::withCount('doctors')
            ->orderBy('name')
            ->get();

        // Only safe, public-facing fields — no phone/address/user_id exposed.
        $doctors = Doctor::with('department:id,name')
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'department_id', 'name', 'sex', 'skill']);

        $stats = [
            'doctors' => Doctor::count(),
            'departments' => Department::count(),
            'patients' => Patient::count(),
        ];

        return view('welcome', compact('departments', 'doctors', 'stats'));
    }
}
