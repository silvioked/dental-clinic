<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('name')->get();
        return view('admin.services', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $action = $request->input('action', 'add');
        $id = (int) $request->input('id', 0);

        if ($action === 'add') {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'price' => ['required', 'numeric', 'min:0'],
                'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:480'],
            ]);
            Service::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'duration_minutes' => $validated['duration_minutes'] ?? 30,
            ]);
            $message = 'Service added.';
        } elseif ($action === 'edit' && $id) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'price' => ['required', 'numeric', 'min:0'],
                'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:480'],
                'is_active' => ['nullable', 'boolean'],
            ]);
            $service = Service::findOrFail($id);
            $service->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'duration_minutes' => $validated['duration_minutes'] ?? 30,
                'is_active' => $request->boolean('is_active'),
            ]);
            $message = 'Service updated.';
        } elseif ($action === 'delete' && $id) {
            Service::where('id', $id)->update(['is_active' => false]);
            $message = 'Service deactivated.';
        } else {
            return redirect()->route('admin.services');
        }

        return redirect()->route('admin.services')->with('success', $message ?? 'Saved.');
    }
}
