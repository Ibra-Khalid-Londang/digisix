<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua data dari database
        $teamMembers = TeamMember::all();
        $services    = Service::all();

        return view('home.index', compact('teamMembers', 'services'));
    }

    /**
     * Endpoint API: kembalikan anggota tim berdasarkan layanan (untuk modal popup)
     */
    public function teamByService(string $serviceKey)
    {
        $members = TeamMember::where('layanan', $serviceKey)->get();
        return response()->json($members);
    }
}