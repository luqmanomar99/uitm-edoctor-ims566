<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function overview()
    {
        $kpi = [
            'waiting' => Consultation::where('status', 'Waiting')->count(),
            'in_progress' => Consultation::whereIn('status', ['Accepted', 'In Progress'])->count(),
            'completed' => Consultation::where('status', 'Completed')->count(),
            'mc_issued' => Consultation::where('mc_eligible', 'Yes')->count(),
        ];

        $totalUsers = User::count();
        $totalPosts = Announcement::count();
        $urgentMemos = Announcement::where('content_type', 'memo')->where('is_urgent', true)->count();
        $lowStockMedicines = Medicine::where('is_active', true)->where('stock_qty', '<=', 10)->orderBy('stock_qty')->get();
        $recentCases = Consultation::with(['student', 'doctor'])->orderByDesc('created_at')->take(6)->get();

        return view('admin.overview', compact(
            'kpi',
            'totalUsers',
            'totalPosts',
            'urgentMemos',
            'lowStockMedicines',
            'recentCases'
        ));
    }

    public function exportReportPdf()
    {
        $cases = Consultation::with(['student', 'doctor', 'prescriptions'])
            ->orderByDesc('created_at')
            ->get();

        $title = 'Pusat Kesihatan UiTM Overall Case Report';
        $generatedBy = Auth::user()->full_name;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('doctor.report-pdf', compact('cases', 'title', 'generatedBy'));
            return $pdf->download('UiTM-Clinic-Summary-' . date('Ymd') . '.pdf');
        }

        return view('doctor.report-pdf', compact('cases', 'title', 'generatedBy'));
    }

    // ---- USERS & ROLES CRUD ----
    public function usersIndex(Request $request)
    {
        $role = $request->query('role', '');
        $search = trim((string) $request->query('q', ''));

        $query = User::query();

        if ($role !== '') {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('full_name', 'like', '%' . $search . '%')
                    ->orWhere('uitm_id', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->orderBy('role')->orderBy('full_name')->paginate(12)->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    public function usersCreate()
    {
        $user = null;
        return view('admin.users.form', compact('user'));
    }

    public function usersStore(Request $request)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string|max:20|unique:users,uitm_id',
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email',
            'phone' => 'nullable|string|max:25',
            'faculty' => 'nullable|string|max:120',
            'role' => 'required|in:student,doctor,counselor,quit_consultant,admin',
            'specialty_title' => 'nullable|string|max:120',
            'password' => 'required|string|min:6',
        ]);

        $requireFirstLogin = $request->boolean('is_first_login');

        User::create([
            'uitm_id' => strtoupper(trim($data['uitm_id'])),
            'full_name' => trim($data['full_name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'faculty' => trim((string) ($data['faculty'] ?? '')),
            'role' => $data['role'],
            'specialty_title' => trim((string) ($data['specialty_title'] ?? '')),
            'password' => Hash::make($data['password']),
            'is_first_login' => $requireFirstLogin,
            'activated_at' => $requireFirstLogin ? null : now(),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'New user account created.');
    }

    public function usersEdit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'uitm_id' => 'required|string|max:20|unique:users,uitm_id,' . $user->id,
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:25',
            'faculty' => 'nullable|string|max:120',
            'role' => 'required|in:student,doctor,counselor,quit_consultant,admin',
            'specialty_title' => 'nullable|string|max:120',
            'password' => 'nullable|string|min:6',
        ]);

        $user->uitm_id = strtoupper(trim($data['uitm_id']));
        $user->full_name = trim($data['full_name']);
        $user->email = strtolower(trim($data['email']));
        $user->phone = trim((string) ($data['phone'] ?? ''));
        $user->faculty = trim((string) ($data['faculty'] ?? ''));
        $user->role = $data['role'];
        $user->specialty_title = trim((string) ($data['specialty_title'] ?? ''));
        $user->is_first_login = $request->boolean('is_first_login');

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User account updated.');
    }

    public function usersDestroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own logged-in account.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User account removed.');
    }
}
