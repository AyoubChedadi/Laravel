@extends('layout')

@section('title', 'Créer un article')

@section('content')
<div class="card">
    <h2>Créer un article</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 15px;">
            <label for="title">Titre</label><br>
            <input type="text" id="title" name="title" value="{{ old('title') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="content">Contenu</label><br>
            <textarea id="content" name="content" rows="6" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" required>{{ old('content') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="image">Image (optionnelle)</label><br>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div>
            <button type="submit" class="btn btn-success">Créer</button>
            <a href="{{ route('articles.index') }}" class="btn btn-danger">Annuler</a>
        </div>
    </form>
</div>
@endsection