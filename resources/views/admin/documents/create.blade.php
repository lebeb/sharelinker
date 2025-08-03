@extends('layouts.app')

@section('content')
    <h2>Ajouter un document</h2>

    <form action="{{ route('documents.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="titre" class="block font-bold">Titre</label>
            <input type="text" name="titre" id="titre" class="border rounded w-full p-2" required>
        </div>

        <div class="mb-4">
            <label for="url_sharepoint" class="block font-bold">URL SharePoint</label>
            <input type="text" name="url_sharepoint" id="url_sharepoint" class="border rounded w-full p-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter</button>
    </form>
@endsection
