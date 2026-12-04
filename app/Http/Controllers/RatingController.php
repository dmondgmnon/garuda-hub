<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Simpan atau perbarui rating proyek (Eloquent ORM + validasi ketat).
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => 'Nilai rating wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
        ]);

        Rating::updateOrCreate(
            [
                'project_id' => $project->id,
                'user_id' => Auth::id(),
            ],
            [
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
            ]
        );

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Rating & ulasan berhasil disimpan!');
    }
}
