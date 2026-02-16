@extends('layout')

@section('title', 'Accès interdit')

@section('content')
<div class="card" style="text-align: center;">
    <h1 style="color: #dc3545; font-size: 72px;">403</h1>
    <h2>Accès interdit</h2>
    <p>{{ $exception->getMessage() ?: 'Vous n\'avez pas l\'autorisation d\'accéder à cette page.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary">Retour à l'accueil</a>
</div>
@endsection