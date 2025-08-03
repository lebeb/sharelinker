@extends('layouts.app')
@section('content')
    <h2>Envoyer le lien du document</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <p><strong>Document :</strong> {{ $document->titre }}</p>
    <form method="post" action="{{ route('file.send', $document) }}">
        @csrf
        <button type="submit">Recevoir le lien sur mon email professionnel</button>
    </form>
@endsection
