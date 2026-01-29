<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the dashboard
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard');
    }

    /**
     * Show clamping records
     */
    public function clampings(): Response
    {
        return Inertia::render('Clampings/Index');
    }

    /**
     * Show payments
     */
    public function payments(): Response
    {
        return Inertia::render('Payments/Index');
    }

    /**
     * Show users management
     */
    public function users(): Response
    {
        return Inertia::render('Users/Index');
    }

    /**
     * Show analytics
     */
    public function analytics(): Response
    {
        return Inertia::render('Analytics/Index');
    }
}
