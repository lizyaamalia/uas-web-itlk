<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacilityController extends Controller
{
    private const IMAGE_DIR = 'facilities';

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $term = trim($search);

        $facilities = Facility::query()
            ->when($term !== '', function ($query) use ($term) {
                $like = "%{$term}%";
                $query->where(function ($q) use ($like) {
                    $q->whereLike('name', $like)
                        ->orWhereLike('description', $like)
                        ->orWhereLike('icon', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');
        } else {
            unset($data['image']);
        }

        Facility::create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function show(Facility $facility): RedirectResponse
    {
        return redirect()->route('admin.facilities.edit', $facility);
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteStoredFile($facility->image);
            $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');
        } else {
            unset($data['image']);
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteStoredFile($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Str::startsWith($path, self::IMAGE_DIR . '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
