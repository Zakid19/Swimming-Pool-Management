<?php
// app/Http/Controllers/Admin/PackageController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'max_meetings'  => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'price'         => 'required|numeric|min:0',
        ]);

        $validated['is_active'] = true;

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'max_meetings'  => 'required|integer|min:1',
            'duration_days' => 'required|integer|min:1',
            'price'         => 'required|numeric|min:0',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil diupdate.');
    }

    public function destroy(Package $package)
    {
        // Cegah hapus jika sudah dipakai di payment
        if ($package->payments()->exists()) {
            return redirect()->route('admin.packages.index')
                ->with('error', 'Paket tidak bisa dihapus karena sudah digunakan.');
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket berhasil dihapus.');
    }

    public function toggle(Package $package)
    {
        $package->update(['is_active' => !$package->is_active]);

        $status = $package->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.packages.index')
            ->with('success', "Paket berhasil {$status}.");
    }
}
