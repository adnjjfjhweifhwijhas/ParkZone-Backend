<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Parking;
use Illuminate\Support\Facades\Storage;

class ParkingController extends Controller
{
    // CREATE
    public function create()
    {
        return view("admin.parkings.create");
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "address" => "required|string|max:255",
            "city" => "required|string",
            "latitude" => "required|numeric",
            "longitude" => "required|numeric",
            "total_places" => "required|integer|min:1",
            "available_places" => "required|integer|min:0",
            "price_per_hour" => "required|integer|min:0",

            "image" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048",
        ]);

        // UPLOAD IMAGE
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('parkings', 'public');
        }

        Parking::create($validated);

        return redirect()
            ->route("admin.parkings.create")
            ->with("success", "Parking ajouté avec succès !");
    }

    // INDEX
    public function index()
    {
        $parkings = Parking::all();

        return view("admin.parkings.index", compact("parkings"));
    }

    // EDIT
    public function edit($id)
    {
        $parking = Parking::findOrFail($id);

        return view("admin.parkings.edit", compact("parking"));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "address" => "required|string|max:255",
            "city" => "required|string",
            "latitude" => "required|numeric",
            "longitude" => "required|numeric",
            "total_places" => "required|integer|min:1",
            "available_places" => "required|integer|min:0",
            "price_per_hour" => "required|integer|min:0",

            "image" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048",
        ]);

        $parking = Parking::findOrFail($id);

        // REMPLACER L'ANCIENNE IMAGE
        if ($request->hasFile('image')) {

            if ($parking->image) {
                Storage::disk('public')->delete($parking->image);
            }

            $validated['image'] = $request->file('image')
                ->store('parkings', 'public');
        }

        $parking->update($validated);

        return redirect()
            ->route('admin.parkings.index')
            ->with('success', 'Parking modifié avec succès !');
    }

    // DESTROY
    public function destroy($id)
    {
        $parking = Parking::findOrFail($id);

        // SUPPRIMER IMAGE
        if ($parking->image) {
            Storage::disk('public')->delete($parking->image);
        }

        $parking->delete();

        return redirect()
            ->route("admin.parkings.index")
            ->with("success", "Parking supprimé avec succès !");
    }
}