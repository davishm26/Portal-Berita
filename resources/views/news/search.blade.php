@extends('layouts.app')

@section('content')
    <h4 class="fw-bold mb-1">Hasil pencarian</h4>
    <p class="text-muted mb-4">
        @if($query)
            Menampilkan hasil untuk: <strong>{{ $query }}</strong>
        @else
            Masukkan kata kunci untuk mencari berita.
        @endif
    </p>

    @if(count($articles) > 0)
        <div class="row g-4">
            @foreach($articles as $article)
                @if($article['title'] !== '[Removed]')
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="{{ $article['urlToImage'] ?? 'https://placehold.co/600x400?text=No+Image' }}"
                                 class="card-img-top"
                                 alt="{{ $article['title'] }}"
                                 onerror="this.src='https://placehold.co/600x400?text=No+Image'">
                            <div class="card-body d-flex flex-column">
                                <p class="text-muted small mb-1">
                                    {{ $article['source']['name'] ?? 'Unknown' }} &middot;
                                    {{ \Carbon\Carbon::parse($article['publishedAt'])->diffForHumans() }}
                                </p>
                                <h6 class="card-title fw-bold">{{ $article['title'] }}</h6>
                                <p class="card-text text-muted small flex-grow-1">
                                    {{ Str::limit($article['description'] ?? '', 100) }}
                                </p>
                                <a href="{{ $article['url'] }}" target="_blank" class="btn btn-sm btn-dark mt-2">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @elseif($query)
        <div class="text-center py-5 text-muted">
            <h5>Tidak ada hasil untuk "{{ $query }}"</h5>
            <p>Coba kata kunci yang berbeda.</p>
        </div>
    @endif
@endsection
