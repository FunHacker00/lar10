<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Perabotan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalPerabotan = Perabotan::count();
        return view('admin.dashboard', compact('totalPasien', 'totalDokter', 'totalPerabotan'));
    }
}
