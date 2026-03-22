<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }

    public function analytics()
    {
        return view('dashboard.analytics');
    }

    public function crm()
    {
        return view('dashboard.crm');
    }

    public function marketing()
    {
        return view('dashboard.marketing');
    }

    public function saas()
    {
        return view('dashboard.saas');
    }

    public function stocks()
    {
        return view('dashboard.stocks');
    }

    public function logistics()
    {
        return view('dashboard.logistics');
    }
}
