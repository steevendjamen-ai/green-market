<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Store;
use Illuminate\Http\Request;

class EmployeeController extends Controller {
    
    // 1. LISTE : Affiche tous les employés
    public function index() {
        $employees = Employee::with('store')->latest()->get();
        return view('employees.index', compact('employees'));
    }

    // 2. CRÉATION : Affiche le formulaire de recrutement
    public function create() {
        $stores = Store::all();
        return view('employees.create', compact('stores'));
    }

    // 3. ENREGISTREMENT : Sauvegarde le nouvel agent
    public function store(Request $request) {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'role'       => 'required|string',
            'store_id'   => 'required|exists:stores,id',
            'phone'      => 'nullable',
            'email'      => 'nullable|email',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'L\'agent a été recruté avec succès !');
    }

    // 4. ÉDITION : Affiche le formulaire pour modifier un employé existant
    public function edit(Employee $employee) {
        $stores = Store::all();
        return view('employees.edit', compact('employee', 'stores'));
    }

    // 5. MISE À JOUR : Enregistre les modifications dans la base
    public function update(Request $request, Employee $employee) {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'role'       => 'required|string',
            'store_id'   => 'required|exists:stores,id',
            'phone'      => 'nullable',
            'email'      => 'nullable|email',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Informations de l\'agent mises à jour !');
    }

    // 6. SUPPRESSION : Retire l'agent de la base de données
    public function destroy(Employee $employee) {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'L\'agent a été retiré de l\'effectif.');
    }
}