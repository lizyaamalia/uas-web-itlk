<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResearcherRequest;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ResearcherController extends Controller
{
    private const PHOTO_DIR = 'researchers';

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $term = trim($search);

        $researchers = Researcher::query()
            ->with('studyProgram')
            ->when($term !== '', function ($query) use ($term) {
                $like = "%{$term}%";
                $query->where(function ($q) use ($like) {
                    $q->whereLike('name', $like)
                        ->orWhereLike('nidn', $like)
                        ->orWhereLike('position', $like)
                        ->orWhereLike('email', $like)
                        ->orWhereLike('expertise', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.researchers.index', compact('researchers', 'search'));
    }

    public function create(): View
    {
        $studyPrograms = StudyProgram::orderBy('name')->get();

        return view('admin.researchers.create', compact('studyPrograms'));
    }

    public function store(ResearcherRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store(self::PHOTO_DIR, 'public');
        } else {
            unset($data['photo']);
        }

        Researcher::create($data);

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil ditambahkan.');
    }

    public function show(Researcher $researcher): RedirectResponse
    {
        return redirect()->route('admin.researchers.edit', $researcher);
    }

    public function edit(Researcher $researcher): View
    {
        $studyPrograms = StudyProgram::orderBy('name')->get();

        return view('admin.researchers.edit', compact('researcher', 'studyPrograms'));
    }

    public function update(ResearcherRequest $request, Researcher $researcher): RedirectResponse
    {
        $data = $request->validated();

        if ($data['name'] !== $researcher->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $researcher->id);
        }

        if ($request->hasFile('photo')) {
            $this->deleteStoredFile($researcher->photo);
            $data['photo'] = $request->file('photo')->store(self::PHOTO_DIR, 'public');
        } else {
            unset($data['photo']);
        }

        $researcher->update($data);

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil diperbarui.');
    }

    public function destroy(Researcher $researcher): RedirectResponse
    {
        $this->deleteStoredFile($researcher->photo);
        $researcher->publications()->detach();
        $researcher->delete();

        return redirect()
            ->route('admin.researchers.index')
            ->with('success', 'Dosen peneliti berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'peneliti';
        $slug = $base;
        $counter = 1;

        while (
            Researcher::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Str::startsWith($path, self::PHOTO_DIR . '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
