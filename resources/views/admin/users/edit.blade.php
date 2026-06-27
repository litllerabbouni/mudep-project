@extends('adminlte::page')

@section('title', 'Modifier utilisateur')

@section('content_header')
    <h1>Modifier utilisateur</h1>
@stop

@section('content')
    @include('admin.partials.alerts')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nom *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Confirmer mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Membre *</label>
                    <select name="member_id" class="form-control" required>
                        @foreach($members as $m)
                            <option value="{{ $m->id }}" {{ old('member_id', $user->member_id) == $m->id ? 'selected' : '' }}>{{ $m->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Roles</label>
                    <select name="role_ids[]" class="form-control" multiple>
                        @php $userRoleIds = $user->roles->pluck('id')->toArray(); @endphp
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ in_array($r->id, old('role_ids', $userRoleIds)) ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_active">Compte actif</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Mettre a jour</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
@stop
