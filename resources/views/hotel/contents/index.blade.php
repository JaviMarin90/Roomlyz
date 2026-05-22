@extends('hotel.layouts.app', [
    'title' => 'Contenidos · '.$hotel->nombre,
    'currentRoute' => 'contents',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('hotel.dashboard') }}" class="topbar__back">← Tu hotel</a>
            <h1>Editor de contenidos</h1>
            <p class="topbar__sub">
                @if(count($plans) === 1)
                    Edita los textos y las fotos de tu web en los 5 idiomas.
                @else
                    Mientras estás en demo puedes preparar el contenido de los dos planes. Cuando contrates uno, ese será el activo.
                @endif
            </p>
        </div>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif

    <div class="matrix">
        <table class="matrix__table">
            <thead>
                <tr>
                    <th>Plan</th>
                    @foreach($locales as $code => $locale)
                        <th>
                            <span class="matrix__locale-code">{{ strtoupper($code) }}</span>
                            <span class="matrix__locale-name">{{ $locale['native'] }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($plans as $plan)
                    <tr>
                        <td class="matrix__plan">
                            <strong>{{ config('roomlyz.plans.'.$plan.'.name') }}</strong>
                            <span>{{ config('roomlyz.plans.'.$plan.'.price') }}€/mes</span>
                        </td>
                        @foreach($locales as $code => $locale)
                            @php
                                $cell = $matrix->get($plan.'.'.$code);
                                $status = $cell ? ($cell->publicado ? 'published' : 'draft') : 'empty';
                            @endphp
                            <td class="matrix__cell matrix__cell--{{ $status }}">
                                <a href="{{ route('hotel.contents.edit', [$plan, $code]) }}" class="matrix__link">
                                    <span class="matrix__status">
                                        @if($status === 'published')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12l5 5L20 7"/></svg>
                                            Publicado
                                        @elseif($status === 'draft')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                            Borrador
                                        @else
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                                            Crear
                                        @endif
                                    </span>
                                    @if($cell)
                                        <span class="matrix__time">Actualizado {{ $cell->updated_at->diffForHumans() }}</span>
                                    @endif
                                </a>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
