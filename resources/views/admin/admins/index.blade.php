@extends('admin.layouts.app', [
    'title' => __('admin.admins_index_title'),
    'currentRoute' => 'admins',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">Administradores</span>
            <h1>{{ __('admin.admins_index_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.admins_index_sub') }}</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn--primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            {{ __('admin.admins_new') }}
        </a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    @php $me = auth('admin')->id(); @endphp

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('admin.admins_th_name') }}</th>
                    <th>{{ __('admin.admins_th_email') }}</th>
                    <th>{{ __('admin.admins_th_2fa') }}</th>
                    <th>{{ __('admin.admins_th_active') }}</th>
                    <th>{{ __('admin.admins_th_last') }}</th>
                    <th class="table__actions"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                    <tr>
                        <td>
                            <a href="{{ route('admin.users.edit', $admin) }}" class="table__name">
                                {{ $admin->nombre }}
                                @if($admin->id === $me)<span class="table__slug">tú</span>@endif
                            </a>
                        </td>
                        <td>{{ $admin->email }}</td>
                        <td>
                            @if($admin->two_factor_enabled)
                                <span class="badge badge--activo">{{ __('admin.admins_2fa_on') }}</span>
                            @else
                                <span class="badge badge--demo">{{ __('admin.admins_2fa_off') }}</span>
                            @endif
                        </td>
                        <td>
                            @if($admin->activo)
                                <span class="badge badge--activo">{{ __('admin.admins_active') }}</span>
                            @else
                                <span class="badge badge--inactivo">{{ __('admin.admins_inactive') }}</span>
                            @endif
                        </td>
                        <td class="table__date">
                            @if($admin->ultimo_login)
                                {{ $admin->ultimo_login->diffForHumans() }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="table__actions">
                            <a href="{{ route('admin.users.edit', $admin) }}" class="table__btn" aria-label="editar">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4Z"/></svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
