<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Mission;
use App\Models\Payement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OffreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste des offres selon rôle
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $offres = Offre::all();
        } elseif ($user->role === 'client') {
            $offres = Offre::whereHas('mission', function($q) use ($user) {
                $q->where('client_id', $user->id);
            })->get();
        } else {
            // exécutant
            $offres = Offre::where('executant_id', $user->id)->get();
        }

        return view('offres.index', compact('offres'));
    }

    // Formulaire création (exécutant seulement)
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'executant') abort(403);

        $missions = Mission::where('status','en_attente')->get();
        return view('offres.create', compact('missions'));
    }

    // Stocker une offre
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'executant') abort(403);

        $validated = $request->validate([
            'mission_id'=>'required|exists:missions,id',
            'montant'=>'required|numeric',
            'message'=>'required|string|max:255',
        ]);

        $validated['executant_id'] = $user->id;
        Offre::create($validated);

        return redirect()->route('offres.index')->with('success','Offre créée');
    }

    // Afficher une offre
    public function show(Offre $offre)
    {
        $this->authorizeAccess($offre);
        return view('offres.show', compact('offre'));
    }

    // CLIENT accepte une offre → création automatique du paiement
    public function accepter(Offre $offre)
    {
        $user = Auth::user();
        if ($user->role !== 'client' || $offre->mission->client_id !== $user->id) {
            abort(403,'Accès interdit');
        }

        $mission = $offre->mission;
        $mission->executant_id = $offre->executant_id;
        $mission->status = 'en_cours';
        $mission->save();

        // Création automatique du paiement
        Payement::create([
            'mission_id' => $mission->id,
            'client_id' => $mission->client_id,
            'executant_id' => $mission->executant_id,
            'montant' => $offre->montant,
            'status' => 'en_attente',
            'liberable' => false,
        ]);

        return redirect()->route('offres.index')->with('success','Offre acceptée, paiement créé.');
    }

    // Vérifie l'accès
    private function authorizeAccess(Offre $offre)
    {
        $user = Auth::user();
        if ($user->role === 'admin') return;
        if ($user->role === 'executant' && $offre->executant_id === $user->id) return;
        if ($user->role === 'client' && $offre->mission->client_id === $user->id) return;
        abort(403);
    }
}
