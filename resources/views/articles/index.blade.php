@extends('layout')

@section('title', 'Liste des articles')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Liste des articles</h2>
        <a href="{{ route('articles.create') }}" class="btn btn-success">Créer un article</a>
    </div>

    <!-- Formulaire de recherche -->
    <form action="{{ route('articles.index') }}" method="GET" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 10px; align-items: center;">
            <input 
                type="text" 
                name="search" 
                placeholder="Rechercher par titre..." 
                value="{{ request('search') }}" 
                style="padding: 8px; width: 300px; border: 1px solid #ddd; border-radius: 4px;"
            >
            <button type="submit" class="btn btn-primary">Rechercher</button>
            @if(request('search'))
                <a href="{{ route('articles.index') }}" class="btn">Réinitialiser</a>
            @endif
        </div>
    </form>

    @if($articles->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                    <tr>
                        <td>{{ $article->id }}</td>
                        <td>{{ $article->title }}</td>
                        <td>{{ $article->user->name }}</td>
                        <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Voir</a>
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifier</a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $articles->links() }}
        </div>
    @else
        <p>
            @if(request('search'))
                Aucun article trouvé pour "{{ request('search') }}".
            @else
                Aucun article trouvé.
            @endif
        </p>
    @endif
</div>
@endsection