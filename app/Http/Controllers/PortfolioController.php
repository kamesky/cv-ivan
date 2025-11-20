<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    // Menampilkan semua portfolio
    public function index()
    {
        $portfolios = Portfolio::all();
        return view('portfolios.index', compact('portfolios'));
    }

    // Menampilkan form create
    public function create()
    {
        return view('portfolios.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv_file' => 'file|mimes:pdf|max:5120', // Max 5MB untuk PDF
            'education' => 'required',
            'experience' => 'required',
            'skills' => 'required'
        ]);

        $data = $request->all();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('portfolio-photos', 'public');
            $data['photo'] = $photoPath;
        }

        // Handle CV file upload
        if ($request->hasFile('cv_file')) {
            $cvPath = $request->file('cv_file')->store('cv-files', 'public');
            $data['cv_file'] = $cvPath;
        }

        Portfolio::create($data);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio created successfully.');
    }

    // Menampilkan detail
    public function show(Portfolio $portfolio)
    {
        return view('portfolios.show', compact('portfolio'));
    }

    // Menampilkan form edit
    public function edit(Portfolio $portfolio)
    {
        return view('portfolios.edit', compact('portfolio'));
    }

    // Update data
    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'cv_file' => 'file|mimes:pdf|max:5120', // Max 5MB untuk PDF
            'education' => 'required',
            'experience' => 'required',
            'skills' => 'required'
        ]);

        $data = $request->all();

        // Handle photo update
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($portfolio->photo) {
                Storage::disk('public')->delete($portfolio->photo);
            }
            
            $photoPath = $request->file('photo')->store('portfolio-photos', 'public');
            $data['photo'] = $photoPath;
        }

        // Handle CV file update
        if ($request->hasFile('cv_file')) {
            // Delete old CV
            if ($portfolio->cv_file) {
                Storage::disk('public')->delete($portfolio->cv_file);
            }
            
            $cvPath = $request->file('cv_file')->store('cv-files', 'public');
            $data['cv_file'] = $cvPath;
        }

        $portfolio->update($data);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio updated successfully.');
    }

    // Hapus data
    public function destroy(Portfolio $portfolio)
    {
        // Delete photo
        if ($portfolio->photo) {
            Storage::disk('public')->delete($portfolio->photo);
        }

        // Delete CV file
        if ($portfolio->cv_file) {
            Storage::disk('public')->delete($portfolio->cv_file);
        }

        $portfolio->delete();

        return redirect()->route('portfolios.index')
            ->with('success', 'Portfolio deleted successfully.');
    }

    // Download CV
    public function downloadCV(Portfolio $portfolio)
    {
        if ($portfolio->cv_file) {
            return Storage::disk('public')->download($portfolio->cv_file);
        }
        
        return redirect()->back()->with('error', 'CV tidak ditemukan.');
    }
}