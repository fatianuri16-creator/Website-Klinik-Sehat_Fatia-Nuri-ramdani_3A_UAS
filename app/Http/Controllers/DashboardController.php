<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;

class DashboardController extends Controller
{
    public function index()
    {

        $totalPasien = Pasien::count();
        
        return view('admin.dashboard',[
            'totalPasien' =>$totalPasien,
            'jadwalDokterTersedia' => null,
            'jadwalDokterPenuh' => null,
            'totalDokter' => null,
        ]); 
        
    }
}
