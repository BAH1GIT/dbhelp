<?php

namespace App\Http\Controllers;

use App\Models\Payement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste des paiements selon rôle
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $payements = Payement::latest()->get();
        } elseif ($user->role === 'client') {
            $payements = Payement::where('client_id',$user->id)->get();
        } else {
            $payements = Payement::where('executant_id',$user->id)->get();
        }

        return view('payements.index', compact('payements'));
    }

    // Affichage paiement
    public function show(Payement $payement)
    {
        $this->authorizeAccess($payement);
        return view('payements.show', compact('payement'));
    }

    // ADMIN : payer l’exécutant si client a validé
    public function payer(Payement $payement)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') abort(403);

        $conclusion = $payement->mission->conclusion;
        if (!$conclusion || $conclusion->validation_client === false) {
            return back()->withErrors('Le client n’a pas encore validé le travail.');
        }

        $commission = $payement->montant * 0.2; // 20% admin
        $montantNet = $payement->montant - $commission;

        $payement->update([
            'status'=>'payee',
            'liberable'=>false,
        ]);

        return back()->with('success', "Paiement effectué à l'exécutant : $montantNet");
    }

    // Vérifie accès
    private function authorizeAccess(Payement $payement)
    {
        $user = Auth::user();
        if ($user->role === 'admin') return;
        if ($user->role === 'client' && $payement->client_id === $user->id) return;
        if ($user->role === 'executant' && $payement->executant_id === $user->id) return;
        abort(403);
    }
}
