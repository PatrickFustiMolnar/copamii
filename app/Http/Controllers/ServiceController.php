<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('user')
            ->available()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('services.index', ['services' => $services]);
    }

    public function store(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'type' => 'required|in:cours,pitch,mentoring,traduction,autre',
            'price' => 'required|numeric|min:0|max:9999',
            'role' => 'required|in:client,prestataire',
            'location' => 'nullable|string|max:255'
        ], [
            'name.required' => 'Le nom du service est obligatoire',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            'description.required' => 'La description est obligatoire',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères',
            'type.required' => 'Le type de service est obligatoire',
            'type.in' => 'Type de service invalide',
            'price.required' => 'Le prix est obligatoire',
            'price.numeric' => 'Le prix doit être un nombre',
            'price.min' => 'Le prix ne peut pas être négatif',
            'price.max' => 'Le prix ne peut pas dépasser 9999€',
            'role.required' => 'Le rôle est obligatoire',
            'role.in' => 'Le rôle doit être client ou prestataire'
        ]);

        try {
            $service = Service::create([
                'user_id' => Auth::id(),
                'name' => strip_tags($request->input('name')),
                'description' => strip_tags($request->input('description')),
                'type' => $request->input('type'),
                'price' => (float) $request->input('price'),
                'role' => $request->input('role'),
                'location' => $request->input('location')
            ]);

            return redirect()->route('services.index')->with('success', 'Service ajouté avec succès!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'ajout du service.')->withInput();
        }
    }
}