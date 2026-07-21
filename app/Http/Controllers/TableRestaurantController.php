<?php

namespace App\Http\Controllers;

use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class TableRestaurantController extends Controller
{
    public function index()
    {
        $tables = TableRestaurant::orderBy('numero')->get();

        return view('restaurant.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('restaurant.tables.form', ['table' => new TableRestaurant()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        TableRestaurant::create($data);

        return redirect()->route('tables-restaurant.index')->with('success', 'Table ajoutée.');
    }

    public function edit(TableRestaurant $tablesRestaurant)
    {
        return view('restaurant.tables.form', ['table' => $tablesRestaurant]);
    }

    public function update(Request $request, TableRestaurant $tablesRestaurant)
    {
        $data = $this->validateData($request);
        $tablesRestaurant->update($data);

        return redirect()->route('tables-restaurant.index')->with('success', 'Table mise à jour.');
    }

    public function destroy(TableRestaurant $tablesRestaurant)
    {
        $tablesRestaurant->delete();

        return redirect()->route('tables-restaurant.index')->with('success', 'Table supprimée.');
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'numero' => 'required|string|max:20',
            'capacite' => 'required|integer|min:1',
            'statut' => 'required|in:libre,occupee',
        ]);
    }
}
