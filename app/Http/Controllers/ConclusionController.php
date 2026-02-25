<?php

namespace App\Http\Controllers;

use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConclusionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $conclusions = Conclusion::all();
        } elseif ($user->role === 'client') {
            $conclusions = Conclusion::where('client_id',$user->id)->get();
        } else {
            $conclusions = Conclusion::where('executant_id',$user->id)->get();
        }
        return view('conclusions.index', compact('conclusions'));
    }

    // Création d’une conclusion par exécutant
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'executant') abort(403);

        $validated = $request->validate([
            'mission_id'=>'required|exists:missions,id',
            'commentaire'=>'nullable|string|max:255',
            'rating'=>'nullable|string|max:10',
        ]);

        $validated['executant_id'] = $user->id;
        $validated['client_id'] = $request->client_id;

        Conclusion::create($validated);

        return redirect()->route('conclusions.index')->with('success','Conclusion créée');
    }

    // Client valide le travail
    public function valider(Conclusion $conclusion)
    {
        $user = Auth::user();
        if ($user->role !== 'client' || $conclusion->client_id !== $user->id) {
            abort(403);
        }

        $conclusion->update(['validation_client'=>true]);

        return back()->with('success','Travail validé. L’admin peut maintenant payer l’exécutant.');
    }
}
