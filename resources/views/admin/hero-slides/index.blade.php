@extends('adminlte::page')

@section('title', 'Slides accueil')

@section('content_header')
    <h1>Slides accueil (Hero)</h1>
    <p class="text-muted small mb-0">Maximum 3 slides actifs affichés sur la page d'accueil, triés par ordre.</p>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary btn-sm">Ajouter un slide</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Ordre</th>
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Statut</th>
                        <th width="140">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slides as $s)
                        <tr>
                            <td>{{ $s->order }}</td>
                            <td>
                                @if($s->image)
                                    <img src="{{ route('storage.file', ['path' => $s->image]) }}" alt="" style="max-height: 40px; width: auto;">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($s->title, 50) }}</td>
                            <td><span class="badge badge-{{ $s->status === 'active' ? 'success' : 'secondary' }}">{{ $s->status }}</span></td>
                            <td>
                                <a href="{{ route('admin.hero-slides.edit', $s) }}" class="btn btn-xs btn-primary">Modifier</a>
                                <form action="{{ route('admin.hero-slides.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce slide ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Aucun slide. Ajoutez-en pour le carrousel de la page d'accueil.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $slides->links() }}</div>
    </div>
@stop
