<?php

namespace Modules\Keycan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Keycan\Services\KeycanService;

class KeycanController extends Controller
{
    public function index(KeycanService $searchConsoleService)
    {
        $sites = $searchConsoleService->fetchWebsites();
        return inertia::render('dashboard/index', [
            'sites' => $sites
        ]);
    }
}