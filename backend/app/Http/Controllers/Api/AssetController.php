<?php

namespace App\Http\Controllers\Api;

use App\DTOs\AssetData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Http\Resources\AssetResource;
use App\Models\Asset;
use App\Services\AssetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function __construct(private readonly AssetService $assets) {}

    public function index()
    {
        $assets = $this->assets->paginate(min(max((int) request('per_page', 15), 1), 100));

        return response()->json([
            'success' => true,
            'data' => AssetResource::collection($assets->items()),
            'meta' => [
                'current_page' => $assets->currentPage(),
                'last_page' => $assets->lastPage(),
                'per_page' => $assets->perPage(),
                'total' => $assets->total(),
            ],
        ]);
    }

    public function store(StoreAssetRequest $request)
    {
        Gate::authorize('create', Asset::class);
        $asset = $this->assets->create(AssetData::fromArray($request->safe()->except('photo')), $request->file('photo'));

        return response()->json([
            'success' => true,
            'message' => 'Aset berhasil ditambahkan!',
            'data' => new AssetResource($asset),
        ], 201);
    }

    public function show(int $id)
    {
        return response()->json([
            'success' => true,
            'data' => new AssetResource($this->assets->find($id)),
        ]);
    }

    public function photo(int $id)
    {
        $asset = $this->assets->find($id);
        abort_if(! $asset->photo_path || ! Storage::disk('public')->exists($asset->photo_path), 404);

        return response()->file(Storage::disk('public')->path($asset->photo_path));
    }

    public function update(UpdateAssetRequest $request, int $id)
    {
        Gate::authorize('update', $this->assets->find($id));
        $asset = $this->assets->update($id, AssetData::fromArray($request->safe()->except('photo')), $request->file('photo'));

        return response()->json([
            'success' => true,
            'message' => 'Aset berhasil diperbarui!',
            'data' => new AssetResource($asset),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        Gate::authorize('delete', $this->assets->find($id));
        $this->assets->delete($id);

        return response()->json(['success' => true, 'message' => 'Aset berhasil dihapus!']);
    }
}
