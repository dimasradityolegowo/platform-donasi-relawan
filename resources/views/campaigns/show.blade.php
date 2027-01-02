@extends('layouts.app')

@section('content')
@include('campaigns._style')
<div class="container py-4" style="max-width:820px">
    @foreach(['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if(session($key))<div class="alert alert-{{ $type }}">{{ session($key) }}</div>@endif
    @endforeach
    @if($campaign->photo)<img src="{{ asset('storage/'.$campaign->photo) }}" class="img-fluid rounded mb-3" alt="{{ $campaign->title }}">@endif
    <h1 class="h3">{{ $campaign->title }}</h1>
    <p class="text-muted">{{ $campaign->category->name }}, oleh {{ $campaign->user->name }}. Batas {{ $campaign->deadline->format('d/m/Y') }}</p>
    <p style="white-space:pre-line">{{ $campaign->description }}</p>

    <h2 class="h5">Progres donasi: {{ $campaign->progress() }}%</h2>
    <p>Rp{{ number_format($campaign->collected_amount, 0, ',', '.') }} dari Rp{{ number_format($campaign->target_amount, 0, ',', '.') }}</p>
    <div style="max-width:280px"><canvas id="progressChart"></canvas></div>

    @if($campaign->managedBy(auth()->user()))
        <div class="d-flex gap-2 my-3">
            <a href="{{ route('campaigns.edit', $campaign) }}" class="btn btn-warning">Edit</a>
            <form method="POST" action="{{ route('campaigns.destroy', $campaign) }}" onsubmit="return confirm('Hapus kampanye ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Hapus</button>
            </form>
        </div>
        <form method="POST" action="{{ route('campaigns.updates.store', $campaign) }}">
            @csrf
            <input name="title" class="form-control mb-2" placeholder="Judul perkembangan" required>
            <textarea name="content" class="form-control mb-2" placeholder="Apa yang terbaru?" required></textarea>
            <button class="btn btn-primary">Tambah perkembangan</button>
        </form>
    @endif

    <h2 class="h5 mt-4">Perkembangan kampanye</h2>
    @forelse($campaign->updates as $u)
        <div class="border-start ps-3 mb-3">
            <strong>{{ $u->title }}</strong> <small class="text-muted">{{ $u->created_at->format('d/m/Y') }}</small>
            <div style="white-space:pre-line">{{ $u->content }}</div>
        </div>
    @empty
        <p>Belum ada kabar terbaru.</p>
    @endforelse
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('progressChart'), {
    type: 'doughnut',
    data: {
        labels: ['Terkumpul', 'Kekurangan'],
        datasets: [{
            data: [{{ (int) $campaign->collected_amount }}, {{ max(0, $campaign->target_amount - $campaign->collected_amount) }}],
            backgroundColor: ['#198754', '#dee2e6']
        }]
    }
});
</script>
@endsection
