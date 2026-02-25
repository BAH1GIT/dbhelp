<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $utilisateurs = Utilisateur::all();
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('utilisateurs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:30',
            'email' => 'required|email|unique:utilisateurs,email',
            'telephone' => 'nullable|string|max:30',
            'role' => 'required|in:client,executant,admin',
            'password' => 'required|string|min:6|confirmed'
        ]);
        Utilisateur::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role' => $request->role,
            'password' => hash::make($request->password),
            'ville' => $request->ville,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude,
        ]);
        return redirect()->route('utilisateurs.index')->with('success', 'utilisateur créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Utilisateur $utilisateur)
    {
        $utilisateur = Utilisateur::findOrFail($utilisateur);
        return view('utilisateurs.show', compact('utilisateur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Utilisateur $utilisateur)
    {
        $utilisateur = Utilisateur::findOrFail($utilisateur);
        return view('utilisateurs.edit', compact('utilisateur'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Utilisateur $utilisateur)
    {
        $request->validate([
            'nom' => 'required|string|max:30',
            'email' => 'required|email|unique:utilisateurs,email',
            'telephone' => 'nullable|string|max:30',
            'role' => 'required|in:client,executant,admin',
        ]);
        $utilisateur->nom=$request->nom;
        $utilisateur->email=$request->email;
        $utilisateur->telephone=$request->telephone;
        $utilisateur->role=$request->role;
        $utilisateur->ville=$request->ville;
        $utilisateur->longitude=$request->longitude;
        $utilisateur->latitude=$request->latitude;

        if($request->filled('password')){
            $utilisateur->password= Hash::make($request->Password);
        }
        $utilisateur->save();
        return redirect()->route('utilisateurs.index')->with('success','utilisateur modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Utilisateur $utilisateur)
    {
      $utilisateur=Utilisateur::findOrFail($utilisateur);
      $utilisateur->delete();
      return redirect()->route('utlisateurs.index')->with('success','utilisateur sipprimer avec succès');
    }
}
