<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::query()->latest('id')->get();

        return view('admin.properties.index', compact('properties'));
    }

    public function create(): View
    {
        return view('admin.properties.create', [
            'property' => new Property([
                'offer' => 'venda',
                'type' => 'apartamento',
                'city' => 'Parauapebas',
                'state' => 'PA',
                'featured' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $property = Property::query()->create($this->payload($request));

        $this->saveGallery($request, $property);

        return redirect()->route('admin.properties.index')->with('status', 'Anuncio criado com sucesso.');
    }

    public function edit(Property $property): View
    {
        $property->load('images');

        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $property->update($this->payload($request, $property));

        $this->saveGallery($request, $property);

        return redirect()->route('admin.properties.index')->with('status', 'Anuncio atualizado com sucesso.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        // Excluir imagens do storage
        if ($property->image && ! str_starts_with($property->image, 'http')) {
            Storage::disk('public')->delete($property->image);
        }

        foreach ($property->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        $property->delete();

        return redirect()->route('admin.properties.index')->with('status', 'Anuncio removido.');
    }

    public function destroyImage(PropertyImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->path);
        $propertyId = $image->property_id;
        $image->delete();

        return redirect()->route('admin.properties.edit', $propertyId)->with('status', 'Imagem removida.');
    }

    // -------------------------------------------------------------------------

    private function payload(Request $request, ?Property $property = null): array
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:180'],
            'code'         => ['nullable', 'string', 'max:30'],
            'description'  => ['required', 'string', 'max:4000'],
            'type'         => ['required', 'in:casa,apartamento,cobertura'],
            'offer'        => ['required', 'in:venda,aluguel'],
            'price'        => ['required', 'integer', 'min:1'],
            'neighborhood' => ['required', 'string', 'max:120'],
            'city'         => ['required', 'string', 'max:120'],
            'state'        => ['required', 'string', 'size:2'],
            'bedrooms'     => ['required', 'integer', 'min:0', 'max:30'],
            'bathrooms'    => ['required', 'integer', 'min:0', 'max:30'],
            'area'         => ['required', 'integer', 'min:1'],
            'banner'       => ['nullable', 'image', 'max:4096'],
            'featured'     => ['nullable', 'boolean'],
        ]);

        $data['code']     = $data['code'] ?? $property?->code ?: 'DV-'.now()->format('ymdHis');
        $data['slug']     = Str::slug($data['title']).'-'.Str::lower($data['code']);
        $data['featured'] = $request->boolean('featured');
        $data['state']    = strtoupper($data['state']);

        // Banner upload
        if ($request->hasFile('banner')) {
            if ($property && $property->image && ! str_starts_with($property->image, 'http')) {
                Storage::disk('public')->delete($property->image);
            }
            $data['image'] = $request->file('banner')->store('properties/banners', 'public');
        } else {
            unset($data['banner']);
            // Mantém a imagem existente se não enviou nova
            if (! isset($data['image'])) {
                $data['image'] = $property?->image
                    ?? 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1400&q=80';
            }
        }

        unset($data['banner']);

        return $data;
    }

    private function saveGallery(Request $request, Property $property): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        $request->validate([
            'gallery.*' => ['image', 'max:4096'],
        ]);

        $order = $property->images()->max('order') ?? 0;

        foreach ($request->file('gallery') as $file) {
            $path = $file->store('properties/gallery', 'public');
            $property->images()->create(['path' => $path, 'order' => ++$order]);
        }
    }
}
