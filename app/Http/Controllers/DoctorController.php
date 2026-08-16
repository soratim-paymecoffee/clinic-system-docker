<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctors = Doctor::with('department')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(function ($q) use ($term) {
                    $q->where('name', 'ilike', "%{$term}%")
                        ->orWhere('skill', 'ilike', "%{$term}%")
                        ->orWhereHas('department', fn ($q) => $q->where('name', 'ilike', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return view('doctors._results', compact('doctors'));
        }

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        return view('doctors.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'sex' => 'nullable|in:male,female',
            'skill' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'create_login' => 'nullable|boolean',
            'email' => 'nullable|required_if:create_login,1|email|max:255|unique:users,email',
            'password' => 'nullable|required_if:create_login,1|string|min:8',
        ]);

        $doctor = Doctor::create([
            'department_id' => $validated['department_id'],
            'name' => $validated['name'],
            'sex' => $validated['sex'] ?? null,
            'skill' => $validated['skill'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        if ($request->boolean('create_login')) {
            $this->attachLogin($doctor, $validated['email'], $validated['password']);
        }

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::orderBy('name')->get();
        $doctor->loadMissing('user');
        return view('doctors.edit', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'sex' => 'nullable|in:male,female',
            'skill' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
        ]);

        $doctor->update($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    /**
     * Create a login account for a doctor who doesn't have one yet, and link
     * it via doctors.user_id — this is what lets a doctor sign in and see
     * only their own appointments/patients on the doctor dashboard.
     */
    public function createLogin(Request $request, Doctor $doctor)
    {
        if ($doctor->user_id) {
            return back()->with('error', 'This doctor already has a login account.');
        }

        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $this->attachLogin($doctor, $validated['email'], $validated['password']);

        return back()->with('success', 'Login account created for Dr. ' . $doctor->name . '.');
    }

    /**
     * Create a User with the doctor role and link it to the given Doctor record.
     *
     * 'role' isn't in User's mass-assignable attribute list, so it's set as a
     * direct property assignment rather than through create()/fill(), which
     * always works regardless of the model's fillable/guarded configuration.
     */
    private function attachLogin(Doctor $doctor, string $email, string $password): void
    {
        $user = new User([
            'name' => $doctor->name,
            'email' => $email,
            'password' => $password, // 'hashed' cast on User handles hashing
        ]);
        $user->role = 'doctor';
        $user->save();

        $doctor->update(['user_id' => $user->id]);
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted.');
    }
}
