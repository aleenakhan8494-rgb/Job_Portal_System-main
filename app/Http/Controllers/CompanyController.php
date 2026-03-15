<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function create()
    {
        return view('company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'industry' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'location' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Company::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
            'industry' => $request->industry,
            'size' => $request->size,
            'website' => $request->website,
            'location' => $request->location,
            'logo_path' => $logoPath,
        ]);

        return redirect()->route('dashboard')->with('success', 'Company profile created');
    }

    public function edit()
    {
        $company = auth()->user()->company;
        if (!$company) {
            return redirect()->route('company.create');
        }
        return view('company.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $company = auth()->user()->company;
        if (!$company) {
            return redirect()->route('company.create');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'industry' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'location' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'industry', 'size', 'website', 'location']);

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($data);

        return back()->with('success', 'Company profile updated');
    }
}
