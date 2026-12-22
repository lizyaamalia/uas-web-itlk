<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResearcherIndexRequest;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class ResearcherController extends Controller
{
    public function index(ResearcherIndexRequest $request): View
    {
        $validated = $request->validated();

        $filters = ['prodi' => $validated['prodi'] ?? null];

        $researchers = Researcher::query()
            ->with('studyProgram')
            ->withCount(['publications as published_publications_count' => function (Builder $q) {
                $q->published();
            }])
            ->search($validated['q'] ?? null)
            ->filter($filters)
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('researchers.index', [
            'researchers' => $researchers,
            'filters' => $filters,
            'q' => $validated['q'] ?? '',
            'programs' => StudyProgram::query()->orderBy('name')->get(['name', 'slug']),
        ]);
    }

    public function show(Researcher $researcher): View
    {
        $researcher->load('studyProgram')
            ->loadCount(['publications as published_publications_count' => function (Builder $q) {
                $q->published();
            }]);

        $publications = $researcher->publications()
            ->published()
            ->with(['researchers.studyProgram'])
            ->orderByDesc('year')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('researchers.show', [
            'researcher' => $researcher,
            'publications' => $publications,
            'typeLabels' => Publication::typeLabels(),
        ]);
    }
}
