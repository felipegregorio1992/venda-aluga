<form class="admin-form" method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <label for="title">Titulo</label>
    <input id="title" type="text" name="title" value="{{ old('title', $property->title) }}" required>
    @error('title')<span class="field-error">{{ $message }}</span>@enderror

    <div class="form-row">
        <div>
            <label for="code">Codigo</label>
            <input id="code" type="text" name="code" value="{{ old('code', $property->code) }}" placeholder="DV-2411">
        </div>
        <div>
            <label for="offer">Oferta</label>
            <select id="offer" name="offer">
                <option value="venda" @selected(old('offer', $property->offer) === 'venda')>Venda</option>
                <option value="aluguel" @selected(old('offer', $property->offer) === 'aluguel')>Aluguel</option>
            </select>
        </div>
        <div>
            <label for="type">Tipo</label>
            <select id="type" name="type">
                <option value="casa" @selected(old('type', $property->type) === 'casa')>Casa</option>
                <option value="apartamento" @selected(old('type', $property->type) === 'apartamento')>Apartamento</option>
                <option value="cobertura" @selected(old('type', $property->type) === 'cobertura')>Cobertura</option>
            </select>
        </div>
    </div>

    <label for="description">Descricao</label>
    <textarea id="description" name="description" rows="5" required>{{ old('description', $property->description) }}</textarea>
    @error('description')<span class="field-error">{{ $message }}</span>@enderror

    <div class="form-row">
        <div>
            <label for="price">Preco (somente numeros)</label>
            <input id="price" type="number" name="price" min="1" value="{{ old('price', $property->price) }}" required>
        </div>
        <div>
            <label for="area">Area m²</label>
            <input id="area" type="number" name="area" min="1" value="{{ old('area', $property->area) }}" required>
        </div>
        <div>
            <label for="bedrooms">Quartos</label>
            <input id="bedrooms" type="number" name="bedrooms" min="0" value="{{ old('bedrooms', $property->bedrooms) }}" required>
        </div>
        <div>
            <label for="bathrooms">Banheiros</label>
            <input id="bathrooms" type="number" name="bathrooms" min="0" value="{{ old('bathrooms', $property->bathrooms) }}" required>
        </div>
    </div>

    <div class="form-row">
        <div>
            <label for="neighborhood">Bairro</label>
            <input id="neighborhood" type="text" name="neighborhood" value="{{ old('neighborhood', $property->neighborhood) }}" required>
        </div>
        <div>
            <label for="city">Cidade</label>
            <input id="city" type="text" name="city" value="{{ old('city', $property->city) }}" required>
        </div>
        <div>
            <label for="state">UF</label>
            <input id="state" type="text" name="state" maxlength="2" value="{{ old('state', $property->state) }}" required>
        </div>
    </div>

    {{-- Banner --}}
    <div class="upload-field">
        <label for="banner">Foto principal (banner)</label>
        @php $currentBanner = $property->exists ? ($property->banner_url ?: null) : null; @endphp
        @if ($currentBanner)
            <div class="upload-preview" id="banner-preview">
                <img src="{{ $currentBanner }}" alt="Banner atual">
                <span class="upload-preview-label">Imagem atual</span>
            </div>
        @else
            <div class="upload-preview" id="banner-preview" hidden></div>
        @endif
        <label class="upload-btn" for="banner">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Escolher imagem
        </label>
        <input id="banner" type="file" name="banner" accept="image/*" data-preview="banner-preview">
        <small class="upload-hint">JPG, PNG ou WEBP · Máx. 4 MB</small>
        @error('banner')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    {{-- Galeria --}}
    <div class="upload-field">
        <label>Galeria de imagens</label>

        @if ($property->exists && $property->images->isNotEmpty())
            <div class="gallery-grid" id="gallery-current">
                @foreach ($property->images as $img)
                    <div class="gallery-thumb" id="gallery-thumb-{{ $img->id }}">
                        <img src="{{ $img->url }}" alt="Foto {{ $loop->iteration }}">
                        <div class="gallery-thumb-remove">
                            <button type="button" title="Remover"
                                data-delete-image="{{ $img->id }}"
                                data-url="{{ route('admin.properties.images.destroy', $img) }}"
                                data-token="{{ csrf_token() }}">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="gallery-grid" id="gallery-preview"></div>

        <label class="upload-btn" for="gallery">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Adicionar fotos
        </label>
        <input id="gallery" type="file" name="gallery[]" accept="image/*" multiple data-gallery-preview="gallery-preview">
        <small class="upload-hint">Selecione uma ou mais imagens · Máx. 4 MB cada</small>
        @error('gallery.*')<span class="field-error">{{ $message }}</span>@enderror
    </div>

    {{-- Destaque --}}
    <label class="toggle-field">
        <div class="toggle-wrap">
            <input type="hidden" name="featured" value="0">
            <input id="featured" type="checkbox" name="featured" value="1" @checked(old('featured', $property->featured))>
            <span class="toggle-track" aria-hidden="true">
                <span class="toggle-thumb"></span>
            </span>
        </div>
        <span class="toggle-label">Mostrar em destaque na home</span>
    </label>

    <div class="form-actions">
        <button class="btn btn-navy" type="submit">{{ $submit }}</button>
        <a class="btn btn-outline-gold" href="{{ route('admin.properties.index') }}">Cancelar</a>
    </div>
</form>
