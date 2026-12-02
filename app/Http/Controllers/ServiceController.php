<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('category')->orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:kiloan,satuan,express'],
            'unit' => ['required', 'string', 'max:20'],
            'price' => ['required', 'numeric', 'min:500'],
            'duration_hours' => ['required', 'integer', 'min:1'],
        ]);

        Service::create(array_merge($validated, ['is_active' => true]));

        return back()->with('success', "Paket layanan '{$validated['name']}' berhasil ditambahkan.");
    }

    public function toggle(Service $service)
    {
        $service->update(['is_active' => ! $service->is_active]);
        return back()->with('success', "Status paket '{$service->name}' diperbarui.");
    }
}
