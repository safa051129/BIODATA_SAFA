<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PortfolioController extends Controller
{
    public function index()
    {
        $user = User::with(['about', 'skills', 'experiences', 'contacts', 'projects'])->first();
        return view('portfolio.index', compact('user'));
    }

    public function about()
    {
        $user = User::with('about')->first();
        return view('portfolio.about', compact('user'));
    }

    public function skills()
    {
        $user = User::with('skills')->first();
        $skills = $user->skills ?? collect();
        return view('portfolio.skills', compact('skills', 'user'));
    }

    public function experiences()
    {
        $user = User::with('experiences')->first();
        return view('portfolio.experiences', compact('user'));
    }

    public function projects()
    {
        $user = User::with('projects')->first();
        $projects = $user->projects ?? collect();
        return view('portfolio.projects', compact('projects', 'user'));
    }

    public function contact()
    {
        $user = User::with('contacts')->first();
        $publicContacts = $user->contacts->where('is_public', true) ?? collect();
        return view('portfolio.contact', compact('user', 'publicContacts'));
    }
}