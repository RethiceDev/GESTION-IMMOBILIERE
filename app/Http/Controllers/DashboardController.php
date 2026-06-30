<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bien;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques des biens
        $tous = Bien::count();
        $poster = Bien::where('statut', 'posté')->count(); // adapte selon tes champs
        $occuper = Bien::where('statut', 'occupé')->count();
        $compter = Bien::where('statut', 'en attente')->count();

        // Biens par mois (année en cours)
        $biensParMois = [];
        for ($m = 1; $m <= 12; $m++) {
            $count = Bien::whereYear('created_at', now()->year)
                        ->whereMonth('created_at', $m)
                        ->count();
            $biensParMois[] = $count;
        }

        // Retourne la vue en passant les variables
        return view('dashboard', compact('tous', 'poster', 'occuper', 'compter', 'biensParMois'));
    }
}