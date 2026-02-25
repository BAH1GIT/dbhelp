<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste des missions selon rôle
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $missions = Mission::latest()->get();
        } elseif ($user->role === 'client') {
            $missions = Mission::where('client_id', $user->id)->get();
        } else {
            // exécutant
            $missions = Mission::where('executant_id', $user->id)->get();
        }

        return view('missions.index', compact('missions'));
    }

    // Formulaire création (client uniquement)
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'client') abort(403);

        return view('missions.create');
    }

    // Stocker la mission
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'client') abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
        ]);

        $validated['client_id'] = $user->id;
        $validated['status'] = 'en_attente'; // par défaut

        Mission::create($validated);

        return redirect()->route('missions.index')->with('success', 'Mission créée avec succès');
    }

    // Afficher une mission
    public function show(Mission $mission)
    {
        $this->authorizeAccess($mission);
        return view('missions.show', compact('mission'));
    }

    // Formulaire édition (admin uniquement)
    public function edit(Mission $mission)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $clients = Utilisateur::where('role', 'client')->get();
        $executants = Utilisateur::where('role', 'executant')->get();

        return view('missions.edit', compact('mission','clients','executants'));
    }

    // Update mission (admin uniquement)
    public function update(Request $request, Mission $mission)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'client_id' => 'required|exists:utilisateurs,id',
            'executant_id' => 'nullable|exists:utilisateurs,id',
            'status' => 'required|in:en_attente,en_cours,terminee',
        ]);

        $mission->update($validated);

        return redirect()->route('missions.index')->with('success', 'Mission mise à jour');
    }

    // Supprimer (admin uniquement)
    public function destroy(Mission $mission)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $mission->delete();

        return redirect()->route('missions.index')->with('success', 'Mission supprimée');
    }

    // Vérifie l'accès pour client/exécutant
    private function authorizeAccess(Mission $mission)
    {
        $user = Auth::user();
        if ($user->role === 'admin') return;
        if ($user->role === 'client' && $mission->client_id === $user->id) return;
        if ($user->role === 'executant' && $mission->executant_id === $user->id) return;

        abort(403);
    }
}
