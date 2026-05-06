<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\DormListing;
use App\Models\Message;
use App\Models\VisitSchedule;
use App\Models\Review;
use App\Models\Notification;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        // System-wide statistics
        $totalUsers = User::count();
        $totalStudents = User::where('user_type', 'student')->count();
        $totalOwners = User::where('user_type', 'owner')->count();
        $totalAdmins = User::where('user_type', 'admin')->count();
        
        $totalListings = DormListing::count();
        $activeListings = DormListing::where('status', 'available')->count();
        
        $totalInquiries = Message::count();
        $totalVisits = VisitSchedule::count();
        $totalReviews = Review::count();

        // Recent activities
        $recentUsers = User::latest()->take(5)->get();
        $recentListings = DormListing::latest()->take(5)->get();
        $recentInquiries = Message::latest()->take(5)->get();

        // Owner verifications
        $pendingVerifications = User::where('user_type', 'owner')
            ->where('verification_status', 'under_review')
            ->count();

        return view('admin.dashboard', compact(
            'admin',
            'totalUsers',
            'totalStudents', 
            'totalOwners',
            'totalAdmins',
            'totalListings',
            'activeListings',
            'totalInquiries',
            'totalVisits',
            'totalReviews',
            'recentUsers',
            'recentListings',
            'recentInquiries',
            'pendingVerifications'
        ));
    }
}
