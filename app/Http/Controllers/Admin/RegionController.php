<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrativePost;
use App\Models\Aldeia;
use App\Models\Municipality;
use App\Models\Suco;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegionController extends Controller
{
    /**
     * Display region hierarchy management dashboard.
     */
    public function index(Request $request): View
    {
        $municipalities = Municipality::withCount(['administrativePosts'])->orderBy('name')->get();

        $selectedMunId = $request->input('municipality_id', $municipalities->first()?->id);
        $posts = AdministrativePost::with(['municipality'])
            ->withCount('sucos')
            ->when($selectedMunId, fn ($q) => $q->where('municipality_id', $selectedMunId))
            ->orderBy('name')
            ->get();

        $selectedPostId = $request->input('post_id', $posts->first()?->id);
        $sucos = Suco::with(['administrativePost.municipality'])
            ->withCount('aldeias')
            ->when($selectedPostId, fn ($q) => $q->where('administrative_post_id', $selectedPostId))
            ->orderBy('name')
            ->get();

        $selectedSucoId = $request->input('suco_id', $sucos->first()?->id);
        $aldeias = Aldeia::with(['suco.administrativePost'])
            ->when($selectedSucoId, fn ($q) => $q->where('suco_id', $selectedSucoId))
            ->orderBy('name')
            ->paginate(20);

        return view('admin.regions.index', compact(
            'municipalities',
            'posts',
            'sucos',
            'aldeias',
            'selectedMunId',
            'selectedPostId',
            'selectedSucoId'
        ));
    }

    // -------------------------------------------------------------------------
    // CRUD: Munisípiu (Municipalities)
    // -------------------------------------------------------------------------
    public function storeMunicipality(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:municipalities,name',
            'code' => 'required|string|max:20|unique:municipalities,code',
        ]);

        Municipality::create($validated);

        return redirect()->route('admin.regions.index')
            ->with('success', "Munisípiu '{$validated['name']}' aumenta ho susesu!");
    }

    public function updateMunicipality(Request $request, int $id): RedirectResponse
    {
        $mun = Municipality::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:municipalities,name,' . $id,
            'code' => 'required|string|max:20|unique:municipalities,code,' . $id,
        ]);

        $mun->update($validated);

        return redirect()->route('admin.regions.index')
            ->with('success', "Munisípiu '{$mun->name}' atualiza ho susesu!");
    }

    public function destroyMunicipality(int $id): RedirectResponse
    {
        $mun = Municipality::findOrFail($id);
        $name = $mun->name;
        $mun->delete();

        return redirect()->route('admin.regions.index')
            ->with('success', "Munisípiu '{$name}' hamate ona!");
    }

    // -------------------------------------------------------------------------
    // CRUD: Posto Administrativu
    // -------------------------------------------------------------------------
    public function storePost(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'municipality_id' => 'required|exists:municipalities,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
        ]);

        if (empty($validated['code'])) {
            $mun = Municipality::findOrFail($validated['municipality_id']);
            $cleanName = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['name']), 0, 4));
            $validated['code'] = $mun->code . '-' . $cleanName;
        }

        AdministrativePost::create($validated);

        return redirect()->route('admin.regions.index', ['municipality_id' => $validated['municipality_id']])
            ->with('success', "Postu Administrativu '{$validated['name']}' aumenta ho susesu!");
    }

    public function updatePost(Request $request, int $id): RedirectResponse
    {
        $post = AdministrativePost::findOrFail($id);

        $validated = $request->validate([
            'municipality_id' => 'required|exists:municipalities,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:30',
        ]);

        $post->update($validated);

        return redirect()->route('admin.regions.index', ['municipality_id' => $post->municipality_id])
            ->with('success', "Postu Administrativu '{$post->name}' atualiza ho susesu!");
    }

    public function destroyPost(int $id): RedirectResponse
    {
        $post = AdministrativePost::findOrFail($id);
        $munId = $post->municipality_id;
        $name = $post->name;
        $post->delete();

        return redirect()->route('admin.regions.index', ['municipality_id' => $munId])
            ->with('success', "Postu Administrativu '{$name}' hamate ona!");
    }

    // -------------------------------------------------------------------------
    // CRUD: Suku (Suco)
    // -------------------------------------------------------------------------
    public function storeSuco(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'administrative_post_id' => 'required|exists:administrative_posts,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:40',
        ]);

        if (empty($validated['code'])) {
            $post = AdministrativePost::findOrFail($validated['administrative_post_id']);
            $cleanName = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['name']), 0, 4));
            $validated['code'] = ($post->code ?? 'PST') . '-' . $cleanName;
        }

        Suco::create($validated);

        return redirect()->route('admin.regions.index', [
            'post_id' => $validated['administrative_post_id'],
        ])->with('success', "Suku '{$validated['name']}' aumenta ho susesu!");
    }

    public function updateSuco(Request $request, int $id): RedirectResponse
    {
        $suco = Suco::findOrFail($id);

        $validated = $request->validate([
            'administrative_post_id' => 'required|exists:administrative_posts,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:40',
        ]);

        $suco->update($validated);

        return redirect()->route('admin.regions.index', ['post_id' => $suco->administrative_post_id])
            ->with('success', "Suku '{$suco->name}' atualiza ho susesu!");
    }

    public function destroySuco(int $id): RedirectResponse
    {
        $suco = Suco::findOrFail($id);
        $postId = $suco->administrative_post_id;
        $name = $suco->name;
        $suco->delete();

        return redirect()->route('admin.regions.index', ['post_id' => $postId])
            ->with('success', "Suku '{$name}' hamate ona!");
    }

    // -------------------------------------------------------------------------
    // CRUD: Aldeia
    // -------------------------------------------------------------------------
    public function storeAldeia(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'suco_id' => 'required|exists:sucos,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:50',
        ]);

        if (empty($validated['code'])) {
            $suco = Suco::findOrFail($validated['suco_id']);
            $cleanName = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['name']), 0, 4));
            $validated['code'] = ($suco->code ?? 'SUC') . '-' . $cleanName;
        }

        Aldeia::create($validated);

        return redirect()->route('admin.regions.index', ['suco_id' => $validated['suco_id']])
            ->with('success', "Aldeia '{$validated['name']}' aumenta ho susesu!");
    }

    public function updateAldeia(Request $request, int $id): RedirectResponse
    {
        $aldeia = Aldeia::findOrFail($id);

        $validated = $request->validate([
            'suco_id' => 'required|exists:sucos,id',
            'name' => 'required|string|max:100',
            'code' => 'nullable|string|max:50',
        ]);

        $aldeia->update($validated);

        return redirect()->route('admin.regions.index', ['suco_id' => $aldeia->suco_id])
            ->with('success', "Aldeia '{$aldeia->name}' atualiza ho susesu!");
    }

    public function destroyAldeia(int $id): RedirectResponse
    {
        $aldeia = Aldeia::findOrFail($id);
        $sucoId = $aldeia->suco_id;
        $name = $aldeia->name;
        $aldeia->delete();

        return redirect()->route('admin.regions.index', ['suco_id' => $sucoId])
            ->with('success', "Aldeia '{$name}' hamate ona!");
    }

    // =========================================================================
    // JSON APIs FOR CASCADING AUTO-POPULATION (NO TYPING REQUIRED)
    // =========================================================================

    /**
     * Get all Municipalities as JSON.
     */
    public function apiMunicipalities(): JsonResponse
    {
        $municipalities = Municipality::orderBy('name')->get(['id', 'name', 'code']);
        return response()->json($municipalities);
    }

    /**
     * Get Administrative Posts under a Municipality.
     */
    public function apiPosts(int $municipalityId): JsonResponse
    {
        $posts = AdministrativePost::where('municipality_id', $municipalityId)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json($posts);
    }

    /**
     * Get Sucos under an Administrative Post.
     */
    public function apiSucos(int $postId): JsonResponse
    {
        $sucos = Suco::where('administrative_post_id', $postId)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json($sucos);
    }

    /**
     * Get Aldeias under a Suco.
     */
    public function apiAldeias(int $sucoId): JsonResponse
    {
        $aldeias = Aldeia::where('suco_id', $sucoId)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json($aldeias);
    }
}
