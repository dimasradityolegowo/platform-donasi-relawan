@extends('layouts.app')

@section('content')
@include('campaigns._style')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ isset($mine) ? 'Kampanye saya' : 'Kampanye donasi' }}</h1>
        @if(in_array(auth()->user()?->role, ['admin', 'campaigner']))
            <a href="{{ route('campaigns.create') }}" class="btn btn-primary">Buat kampanye</a>
        @endif
    </div>

    @unless(isset($mine))
    <form class="row g-2 mb-4">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul kampanye"></div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="time" class="form-select">
                <option value="">Semua waktu</option>
                <option value="active" @selected(request('time') === 'active')>Berjalan</option>
                <option value="ended" @selected(request('time') === 'ended')>Berakhir</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100">Cari</button></div>
    </form>
    @endunless

    <div class="row g-4">
        @forelse($campaigns as $c)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($c->photo)<img src="{{ asset('storage/'.$c->photo) }}" class="card-img-top" style="height:180px;object-fit:cover" alt="{{ $c->title }}">@endif
                    <div class="card-body">
                        <small class="text-muted">{{ $c->category->name }} @isset($mine) ({{ $c->status }}) @endisset</small>
                        <h2 class="h5"><a href="{{ route('campaigns.show', $c) }}" class="stretched-link text-decoration-none">{{ $c->title }}</a></h2>
                        <div class="progress mb-2"><div class="progress-bar" style="width:{{ $c->progress() }}%"></div></div>
                        <div>Rp{{ number_format($c->collected_amount, 0, ',', '.') }} dari Rp{{ number_format($c->target_amount, 0, ',', '.') }}</div>
                        <small>Batas: {{ $c->deadline->format('d/m/Y') }}</small>
                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada kampanye yang cocok.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $campaigns->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
