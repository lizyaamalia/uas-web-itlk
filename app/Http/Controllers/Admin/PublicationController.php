<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\Researcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();

        $publications = Publication::query()
            ->with('researchers')
            ->search($search)
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.publications.index', compact('publications', 'search'));
    }

    public function create(): View
    {
        $researchers = Researcher::orderBy('name')->get();
        $types = Publication::typeLabels();

        return view('admin.publications.create', compact('researchers', 'types'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        $publication = Publication::create($data);
        $this->syncResearchers($publication, $request->input('researchers', []));

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function show(Publication $publication): RedirectResponse
    {
        return redirect()->route('admin.publications.edit', $publication);
    }

    public function edit(Publication $publication): View
    {
        $publication->load('researchers');
        $researchers = Researcher::orderBy('name')->get();
        $types = Publication::typeLabels();
        $selectedResearchers = $publication->researchers->pluck('id')->toArray();

        return view('admin.publications.edit', compact(
            'publication',
            'researchers',
            'types',
            'selectedResearchers'
        ));
    }

    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $data = $this->validateData($request, $publication->id);

        if ($data['title'] !== $publication->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $publication->id);
        }

        $data['is_published'] = $request->boolean('is_published');

        $publication->update($data);
        $this->syncResearchers($publication, $request->input('researchers', []));

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->researchers()->detach();
        $publication->delete();

        return redirect()
            ->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'abstract' => ['nullable', 'string'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'type' => ['required', Rule::in(array_keys(Publication::typeLabels()))],
            'venue' => ['nullable', 'string', 'max:255'],
            'doi' => ['nullable', 'string', 'max:255'],
            'file_url' => ['nullable', 'url', 'max:500'],
            'researchers' => ['nullable', 'array'],
            'researchers.*' => ['integer', 'exists:researchers,id'],
        ]);

        $data['abstract'] = $data['abstract'] ?? '';

        return $data;
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Publication::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function syncResearchers(Publication $publication, array $researcherIds): void
    {
        $syncData = [];
        foreach (array_values(array_unique($researcherIds)) as $index => $id) {
            $syncData[$id] = ['author_order' => $index + 1];
        }

        $publication->researchers()->sync($syncData);
    }
}