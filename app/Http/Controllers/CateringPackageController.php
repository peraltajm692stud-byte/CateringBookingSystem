<?php

namespace App\Http\Controllers;

use App\Models\CateringPackage;
use Illuminate\Http\Request;

class CateringPackageController extends Controller
{
    public function index()
    {
        $packages = CateringPackage::all();

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'max_pax' => 'required|integer',
        ]);

        CateringPackage::create($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'Package added successfully.');
    }

    public function show(CateringPackage $package)
    {
        return view('packages.show', compact('package'));
    }

    public function edit(CateringPackage $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, CateringPackage $package)
    {
        $request->validate([
            'package_name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'max_pax' => 'required|integer',
        ]);

        $package->update($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(CateringPackage $package)
    {
        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}