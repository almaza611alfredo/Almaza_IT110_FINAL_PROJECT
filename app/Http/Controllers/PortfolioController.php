<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function index(): Response
    {
        $owner = User::where('email', env('PORTFOLIO_OWNER_EMAIL'))->first();

        return Inertia::render('Portfolio', [
            'projects' => Project::latest()->get(),
            'ownerAvatar' => $owner?->avatar_url
                ?? 'https://ui-avatars.com/api/?name=Jhon+Lee+Emboy&background=059669&color=ffffff&size=256',
        ]);
    }
}