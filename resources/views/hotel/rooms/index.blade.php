@extends('hotel.layouts.app', [
    'title' => __('panel.roomsidx_title'),
    'currentRoute' => 'rooms',
])

@section('topbar')
    <div class="topbar__row">
        <div>
            <span class="eyebrow">{{ __('panel.roomsidx_eyebrow') }}</span>
            <h1>{{ __('panel.roomsidx_heading') }}</h1>
            <p class="topbar__sub">{{ __('panel.roomsidx_count_review', ['count' => $hotel->rooms->count()]) }}</p>
        </div>
        <a href="{{ route('hotel.rooms.create') }}" class="btn btn--primary">{{ __('panel.roomsidx_new_room') }}</a>
    </div>
@endsection

@section('content')
    @if(session('flash_success'))
        <div class="flash flash--success">{{ session('flash_success') }}</div>
    @endif
    @if($pendingCount > 0)
        <div class="flash" style="background:#fef6e1;border:1px solid #f5d390;color:#7c5e16;padding:0.8rem 1rem;border-radius:8px;margin-bottom:1rem">
            @if($pendingCount > 1)
                {!! __('panel.roomsidx_pending_plural', ['count' => '<strong>'.$pendingCount.'</strong>']) !!}
            @else
                {!! __('panel.roomsidx_pending_single', ['count' => '<strong>'.$pendingCount.'</strong>']) !!}
            @endif
        </div>
    @endif

    @if($hotel->rooms->isEmpty())
        <div class="panel panel--empty">
            <p>{{ __('panel.roomsidx_empty_hint') }}</p>
            <a href="{{ route('hotel.rooms.create') }}" class="btn btn--primary">{{ __('panel.roomsidx_add_first') }}</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('panel.roomsidx_th_name') }}</th>
                        <th>{{ __('panel.roomsidx_th_guests') }}</th>
                        <th>{{ __('panel.roomsidx_th_beds') }}</th>
                        <th>{{ __('panel.roomsidx_th_bathrooms') }}</th>
                        <th>{{ __('panel.roomsidx_th_area') }}</th>
                        <th class="table__actions"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hotel->rooms as $room)
                        @php
                            $tr = $room->translations->firstWhere('idioma', $hotel->idioma_default ?? 'es')
                                ?? $room->translations->first();
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('hotel.rooms.edit', $room) }}" class="table__name">{{ $tr?->nombre ?? __('panel.roomsidx_no_name') }}</a>
                                <span class="table__slug">{{ $room->slug }}</span>
                            </td>
                            <td>{{ $room->capacity ?? '—' }}</td>
                            <td>{{ $room->beds ?? '—' }}</td>
                            <td>{{ $room->bathrooms ?? '—' }}</td>
                            <td>{{ $room->area_m2 ?? '—' }}</td>
                            <td class="table__actions">
                                <a href="{{ route('hotel.rooms.edit', $room) }}" class="btn btn--secondary" style="padding:0.4rem 0.8rem;font-size:0.8rem">{{ __('panel.roomsidx_edit') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
