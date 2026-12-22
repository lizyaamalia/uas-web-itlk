<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicationIndexRequest;
use App\Models\Publication;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class PublicationController extends Controller
{
    public function index(PublicationIndexRequest $request): View
    {
        $validated = $request->validated();

        $filters = [
            'year' => $validated['year'] ?? null,
            'type' => $validated['type'] ?? null,
            'prodi' => $validated['prodi'] ?? null,
        ];

        $publications = Publication::query()
            ->published()
            ->search($validated['q'] ?? null)
            ->filter($filters)
            ->with(['researchers.studyProgram'])
            ->orderByDesc('year')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('publications.index', [
            'publications' => $publications,
            'filters' => $filters,
            'q' => $validated['q'] ?? '',
            'years' => Publication::query()->published()->distinct()->orderByDesc('year')->pluck('year'),
            'types' => Publication::typeLabels(),
            'programs' => StudyProgram::query()->orderBy('name')->get(['name', 'slug']),
            'activeFilterCount' => count(array_filter($filters, fn ($value) => $value !== null && $value !== '')),
        ]);
    }

    public function show(Publication $publication): View
    {
        abort_unless($publication->is_published, 404);

        $publication->load(['researchers.studyProgram']);

        return view('publications.show', [
            'publication' => $publication,
            'primaryProgram' => $publication->researchers->first()?->studyProgram,
            'doiUrl' => str_starts_with((string) $publication->doi, '10.')
                ? 'https://doi.org/'.$publication->doi
                : null,
        ]);
    }
}
