@extends('layout')

@section('title', $article->title)

@section('content')
<div class="card">
    <h2>{{ $article->title }}</h2>
    
    <p><strong>Auteur :</strong> {{ $article->user->name }}</p>
    <p><strong>Date de création :</strong> {{ $article->created_at->format('d/m/Y à H:i') }}</p>

    @if($article->image_path)
        <div style="margin: 20px 0;">
            <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width: 100%; height: auto; border-radius: 8px;">
        </div>
    @endif

    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px;">
        <p style="white-space: pre-line;">{{ $article->content }}</p>
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('articles.index') }}" class="btn btn-primary">Retour à la liste</a>
        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifier</a>
        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
    </div>
</div>
@endsection