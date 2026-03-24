<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    // ── Blade methods ─────────────────────────────────────
    public function index()      { return view('dashboard.index'); }
    public function analytics()  { return view('dashboard.analytics'); }
    public function crm()        { return view('dashboard.crm'); }
    public function marketing()  { return view('dashboard.marketing'); }
    public function saas()       { return view('dashboard.saas'); }
    public function stocks()     { return view('dashboard.stocks'); }
    public function logistics()  { return view('dashboard.logistics'); }

    // ── Inertia/Vue methods ───────────────────────────────
    public function vueIndex()     { return Inertia::render('Vue/Dashboard/Index'); }
    public function vueAnalytics() { return Inertia::render('Vue/Dashboard/Analytics'); }
    public function vueCrm()       { return Inertia::render('Vue/Dashboard/Crm'); }
    public function vueMarketing() { return Inertia::render('Vue/Dashboard/Marketing'); }
    public function vueSaas()      { return Inertia::render('Vue/Dashboard/Saas'); }
    public function vueStocks()    { return Inertia::render('Vue/Dashboard/Stocks'); }
    public function vueLogistics() { return Inertia::render('Vue/Dashboard/Logistics'); }
}
