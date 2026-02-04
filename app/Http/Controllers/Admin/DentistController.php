<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dentist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DentistController extends Controller
{
    public function index(): View
    {
        $dentists = Dentist::orderBy('name')->get();
        return view('admin.dentists', compact('dentists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $action = $request->input('action', 'add');
        $id = (int) $request->input('id', 0);

        if ($action === 'add') {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'specialization' => ['nullable', 'string', 'max:255'],
                'bio' => ['nullable', 'string'],
            ]);
            Dentist::create($validated);
            $message = 'Dentist added.';
        } elseif ($action === 'edit' && $id) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'specialization' => ['nullable', 'string', 'max:255'],
                'bio' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ]);
            $dentist = Dentist::findOrFail($id);
            $dentist->update([
                'name' => $validated['name'],
                'specialization' => $validated['specialization'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);
            $message = 'Dentist updated.';
        } elseif ($action === 'delete' && $id) {
            Dentist::where('id', $id)->update(['is_active' => false]);
            $message = 'Dentist deactivated.';
        } else {
            return redirect()->route('admin.dentists');
        }

        return redirect()->route('admin.dentists')->with('success', $message ?? 'Saved.');
    }
}
