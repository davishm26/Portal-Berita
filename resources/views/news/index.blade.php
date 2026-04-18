@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h4 class="fw-bold mb-3">Top Headlines</h4>
        <div class="d-flex flex-wrap gap-2 mb-4">
            @foreach($categories as $cat)
                <a href="{{ route('news.index', ['category' => $cat]) }}"
                   class="btn btn-sm {{ $category === $cat ? 'btn-dark' : 'btn-outline-secondary' }} badge-category">
                    {{ ucfirst($cat) }}
                </a>
            @endforeach
        </div>
    </div>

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
    @else
        <div class="text-center py-5 text-muted">
            <h5>Berita tidak tersedia saat ini.</h5>
            <p>Pastikan API key sudah benar dan koneksi internet aktif.</p>
        </div>
    @endif
@endsection
