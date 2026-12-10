@extends('role-permession::layouts.ui')

@section('title', __('Roles'))

@section('content')
    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('Roles') }}</h1>
            @canAbility('roles.create')
                <a class="rp-btn rp-btn-primary" href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.create') }}">
                    {{ __('New role') }}
                </a>
            @endcanAbility
        </div>

        @if ($roles->isEmpty())
            <div class="rp-empty">{{ __('No roles yet. Create the first role to assign abilities.') }}</div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Abilities') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td>{{ trans_choice(':count permission|:count permissions', $role->abilities_count) }}</td>
                            <td>
                                <div class="rp-actions">
                                    @canAbility('roles.update')
                                        <a class="rp-btn rp-btn-secondary rp-btn-sm"
                                           href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.edit', $role) }}">
                                            {{ __('Edit') }}
                                        </a>
                                    @endcanAbility
                                    @canAbility('roles.delete')
                                        <form method="POST"
                                              action="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.destroy', $role) }}"
                                              onsubmit="return confirm('{{ __('Delete this role?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rp-btn rp-btn-danger rp-btn-sm">{{ __('Delete') }}</button>
                                        </form>
                                    @endcanAbility
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
