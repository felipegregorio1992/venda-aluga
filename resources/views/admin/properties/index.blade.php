@extends('layouts.admin')

@section('title', 'Anuncios')
@section('heading', 'Anuncios de imoveis')

@section('content')
<div class="admin-toolbar">
    <p>{{ $properties->count() }} anuncios cadastrados</p>
    <a class="btn btn-gold" href="{{ route('admin.properties.create') }}">Novo anuncio</a>
</div>

<div class="admin-card" data-datatable>
    <div class="datatable-controls">
        <label class="datatable-search">
            <span>Buscar</span>
            <input type="search" data-dt-search placeholder="Titulo, codigo, bairro, cidade...">
        </label>
        <label class="datatable-size">
            <span>Por pagina</span>
            <select data-dt-size>
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </label>
    </div>

    <table class="admin-table datatable">
        <thead>
            <tr>
                <th data-dt-sort="title" data-dt-type="text">Imovel</th>
                <th data-dt-sort="offer" data-dt-type="text">Oferta</th>
                <th data-dt-sort="price" data-dt-type="number">Preco</th>
                <th data-dt-sort="location" data-dt-type="text">Localizacao</th>
                <th data-dt-sort="featured" data-dt-type="number">Destaque</th>
                <th></th>
            </tr>
        </thead>
        <tbody data-dt-body>
            @foreach ($properties as $property)
                <tr
                    data-title="{{ $property->title }}"
                    data-code="{{ $property->code }}"
                    data-location="{{ $property->location }}"
                    data-offer="{{ $property->offer }}"
                    data-price="{{ $property->price }}"
                    data-featured="{{ $property->featured ? 1 : 0 }}"
                >
                    <td>
                        <strong>{{ $property->title }}</strong>
                        <small>{{ $property->code }}</small>
                    </td>
                    <td>{{ $property->offer_label }}</td>
                    <td data-dt-value="{{ $property->price }}">{{ $property->formatted_price }}</td>
                    <td>{{ $property->location }}</td>
                    <td>{{ $property->featured ? 'Sim' : 'Nao' }}</td>
                    <td class="actions">
                        <a href="{{ route('admin.properties.edit', $property) }}">Editar</a>
                        <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" onsubmit="return confirm('Remover este anuncio?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="datatable-empty" data-dt-empty hidden>Nenhum anuncio encontrado.</div>

    <div class="datatable-footer">
        <p data-dt-info>Mostrando 0 de 0 anuncios</p>
        <nav class="datatable-pagination" data-dt-pagination aria-label="Paginacao"></nav>
    </div>
</div>
@endsection
