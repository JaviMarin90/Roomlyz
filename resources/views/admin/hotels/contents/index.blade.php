@extends('admin.layouts.app', [
    'title' => __('admin.contents_index_title', ['name' => $hotel->nombre]),
    'currentRoute' => 'hotels',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="topbar__back">← {{ $hotel->nombre }}</a>
            <h1>{{ __('admin.contents_index_h1') }}</h1>
            <p class="topbar__sub">{{ __('admin.contents_index_sub') }}</p>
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
                    <th>{{ __('admin.contents_matrix_plan') }}</th>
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
                                <a href="{{ route('admin.hotels.contents.edit', [$hotel, $plan, $code]) }}"
                                   class="matrix__link">
                                    <span class="matrix__status">
                                        @if($status === 'published')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12l5 5L20 7"/></svg>
                                            {{ __('admin.contents_matrix_status_published') }}
                                        @elseif($status === 'draft')
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                            {{ __('admin.contents_matrix_status_draft') }}
                                        @else
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                                            {{ __('admin.contents_matrix_create') }}
                                        @endif
                                    </span>
                                    @if($cell)
                                        <span class="matrix__time">
                                            {{ __('admin.contents_matrix_last_update', ['time' => $cell->updated_at->diffForHumans()]) }}
                                        </span>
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
