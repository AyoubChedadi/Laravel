@extends('layout')

@section('title', 'Modifier l\'article')

@section('content')
<div class="card">
    <h2>Modifier l'article</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="title">Titre</label><br>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="content">Contenu</label><br>
            <textarea id="content" name="content" rows="6" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>{{ old('content', $article->content) }}</textarea>
        </div>

        @if($article->image_path)
            <div style="margin-bottom: 15px;">
                <p><strong>Image actuelle :</strong></p>
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width: 300px; height: auto; border-radius: 8px;">
            </div>
        @endif

        <div style="margin-bottom: 15px;">
            <label for="image">Nouvelle image (optionnelle)</label><br>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div>
            <button type="submit" class="btn btn-success">Modifier</button>
            <a href="{{ route('articles.index') }}" class="btn btn-danger">Annuler</a>
        </div>
    </form>
</div>
@endsection