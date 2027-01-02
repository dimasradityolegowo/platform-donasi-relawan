@extends('layouts.app')

@section('content')
@include('campaigns._style')
<div class="container py-4" style="max-width:720px">
    <h1 class="h3">{{ $campaign->exists ? 'Edit kampanye' : 'Buat kampanye' }}</h1>
    @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ $campaign->exists ? route('campaigns.update', $campaign) : route('campaigns.store') }}">
        @csrf
        @if($campaign->exists) @method('PUT') @endif
        <label class="form-label">Judul</label>
        <input name="title" class="form-control mb-3" value="{{ old('title', $campaign->title) }}" required>
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select mb-3" required>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $campaign->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="6" class="form-control mb-3" required>{{ old('description', $campaign->description) }}</textarea>
        <label class="form-label">Target donasi (Rp)</label>
        <input type="number" name="target_amount" min="10000" class="form-control mb-3" value="{{ old('target_amount', $campaign->target_amount) }}" required>
        <label class="form-label">Batas waktu</label>
        <input type="date" name="deadline" class="form-control mb-3" value="{{ old('deadline', $campaign->deadline?->format('Y-m-d')) }}" required>
        <label class="form-label">Foto (JPG/PNG, maks. 2 MB)</label>
        <input type="file" name="photo" accept="image/jpeg,image/png" class="form-control mb-3">
        <button class="btn btn-primary">Simpan kampanye</button>
    </form>
</div>
@endsection
