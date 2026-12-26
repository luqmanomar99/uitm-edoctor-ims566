<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Consultation;
use App\Models\Medicine;
use App\Models\User;
use Carbon\Carbon;

class HomeController extends Controller
{
    // Helper to check if Medical Clinic & e-Doctor is open right now (Malaysia Time)
    public static function clinicStatus(): array
    {
        $now = Carbon::now('Asia/Kuala_Lumpur');
        $day = $now->dayOfWeek; // 0 = Sun, 1 = Mon ... 5 = Fri, 6 = Sat
        $time = (int) $now->format('Hi'); // e.g. 830, 1445, 2100

        $isOpen = false;
        $label = 'Closed Now';
        $detail = 'Opens Monday - Thursday at 8:00 AM';

        if ($day >= 1 && $day <= 4) {
            if ($time >= 800 && $time < 2100) {
                $isOpen = true;
                $label = 'Open Now';
                $detail = 'Medical Clinic & e-Doctor open until 9:00 PM (Last Reg 8:45 PM)';
            } elseif ($time < 800) {
                $detail = 'Opens today at 8:00 AM';
            } else {
                $detail = 'Opens tomorrow at 8:00 AM';
            }
        } elseif ($day === 5) {
            if ($time >= 800 && $time < 1215) {
                $isOpen = true;
                $label = 'Open Now';
                $detail = 'Friday morning session until 12:15 PM (Last Reg 12:00 PM)';
            } elseif ($time >= 1215 && $time < 1445) {
                $detail = 'Friday break — reopens at 2:45 PM';
            } elseif ($time >= 1445 && $time < 2100) {
                $isOpen = true;
                $label = 'Open Now';
                $detail = 'Friday afternoon session until 9:00 PM (Last Reg 8:45 PM)';
            } elseif ($time < 800) {
                $detail = 'Opens today at 8:00 AM';
            } else {
                $detail = 'Weekend closed — reopens Monday at 8:00 AM';
            }
        } else {
            $detail = 'Weekend / Public Holiday — Closed (Reopens Monday 8:00 AM)';
        }

        return [
            'is_open' => $isOpen,
            'label' => $label,
            'detail' => $detail,
            'current_time' => $now->format('D, d M Y · g:i A'),
        ];
    }

    public function index()
    {
        $slides = Announcement::with('category')
            ->where('show_in_slider', true)
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->take(7)
            ->get();

        $latestMemos = Announcement::with('category')
            ->where('content_type', 'memo')
            ->orderByDesc('is_urgent')
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $clinicStatus = self::clinicStatus();

        $stats = [
            'students' => User::where('role', 'student')->count(),
            'staff' => User::whereIn('role', ['doctor', 'counselor', 'quit_consultant'])->count(),
            'medicines' => Medicine::where('is_active', true)->count(),
            'consultations' => Consultation::count(),
        ];

        return view('home', compact('slides', 'latestMemos', 'clinicStatus', 'stats'));
    }

    public function services()
    {
        $clinicStatus = self::clinicStatus();
        $staff = User::whereIn('role', ['doctor', 'counselor', 'quit_consultant'])
            ->orderBy('role')
            ->get();

        return view('services', compact('clinicStatus', 'staff'));
    }
}
