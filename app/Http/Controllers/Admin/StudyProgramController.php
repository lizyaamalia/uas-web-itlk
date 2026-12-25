<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $term = trim($search);

        $studyPrograms = StudyProgram::query()
            ->withCount('researchers')
            ->when($term !== '', function ($query) use ($term) {
                $like = "%{$term}%";
                $query->where(function ($q) use ($like) {
                    $q->whereLike('name', $like)
                        ->orWhereLike('degree', $like)
                        ->orWhereLike('accreditation', $like)
                        ->orWhereLike('description', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'search'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        StudyProgram::create($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function show(StudyProgram $studyProgram): RedirectResponse
    {
        return redirect()->route('admin.study-programs.edit', $studyProgram);
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();

        if ($data['name'] !== $studyProgram->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $studyProgram->id);
        }

        $studyProgram->update($data);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        if ($studyProgram->researchers()->exists()) {
            return back()->with('error', 'Program studi tidak dapat dihapus karena masih memiliki dosen peneliti.');
        }
    
        $studyProgram->delete();
    
        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'program-studi';
        $slug = $base;
        $counter = 1;

        while (
            StudyProgram::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
