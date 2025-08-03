@extends('layouts.app')
@section('content')
<h2>Liste des documents</h2>
<a href="{{ route('documents.create') }}" class="btn btn-primary">Ajouter un document</a>
<table class="table mt-3">
    <thead>
        <tr>
            <th>ID</th><th>Titre</th><th>URL SharePoint</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($documents as $doc)
        <tr>
            <td>{{ $doc->id }}</td>
            <td>{{ $doc->titre }}</td>
            <td><a href="{{ $doc->url_sharepoint }}" target="_blank">Lien</a></td>
            <td>
                <a href="{{ route('documents.edit', $doc) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('documents.destroy', $doc) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce document ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
