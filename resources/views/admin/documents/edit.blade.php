@extends('layouts.app')
@section('content')
<h2>Modifier le document</h2>
<form action="{{ route('documents.update', $document) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label for="titre">Titre</label>
        <input type="text" name="titre" value="{{ $document->titre }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="url_sharepoint">URL SharePoint</label>
        <input type="url" name="url_sharepoint" value="{{ $document->url_sharepoint }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
@endsection
