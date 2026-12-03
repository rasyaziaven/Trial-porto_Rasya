<?php

namespace App\Http\Controllers;

use App\Models\Pendidikan;
use App\Models\Portofolio;
use App\Models\Profil;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio landing page.
     */
    public function index(): View
    {
        $profil = Profil::find(1);
        $portofolios = Portofolio::all();
        $skills = Skill::all();
        $pendidikans = Pendidikan::all();

        return view('portfolio.index', compact(
            'profil',
            'portofolios',
            'skills',
            'pendidikans'
        ));
    }
}
