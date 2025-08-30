@extends('layout.main')

@section('content')
<section id="berita" class="bg-light py-5">
    <div class="container">
        <h3 class="text-center fw-bold mb-4">Berita Terkini</h3>

        {{-- Tombol Tambah untuk Admin --}}
        @auth
            @if (auth()->user()->role === 'admin')
                <div class="text-end mb-3">
                    <a href="{{ route('berita.create') }}" class="btn btn-success">
                        + Tambah Berita
                    </a>
                </div>
            @endif
        @endauth

        <div class="row">
            @forelse ($berita as $news)
                <div class="col-md-3 col-sm-6 mb-3">
                    <div class="card shadow-sm h-100 small-card">
                        <img src="{{ asset('storage/' . $news->foto) }}"
                             class="card-img-top"
                             alt="Berita"
                             style="object-fit: cover; height: 150px;">

                        <div class="card-body p-2 d-flex flex-column">
                            <h6 class="card-title mb-1 text-truncate">{{ $news->judul }}</h6>
                            <p class="card-text small flex-grow-1">{{ Str::limit($news->deskripsi, 60) }}</p>

                            <div class="d-flex justify-content-between">
                                <!-- Tombol Baca -->
                                <a href="#" class="btn btn-primary btn-sm"
                                   data-bs-toggle="modal"
                                   data-bs-target="#modalBerita{{ $news->id }}">
                                    Baca
                                </a>

                                {{-- Tombol Edit & Hapus untuk Admin --}}
                                @auth
                                    @if (auth()->user()->role === 'admin')
                                        <button class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $news->id }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('berita.delete', $news->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Berita -->
                <div class="modal fade" id="modalBerita{{ $news->id }}" tabindex="-1"
                     aria-labelledby="modalLabel{{ $news->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel{{ $news->id }}">{{ $news->judul }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $news->foto) }}"
                                     class="img-fluid mb-3"
                                     alt="Berita"
                                     style="max-width: 300px; height: auto;">
                                <p class="small text-start">{{ $news->deskripsi }}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Berita (Opsional) -->
                <div class="modal fade" id="modalEdit{{ $news->id }}" tabindex="-1"
                     aria-labelledby="modalEditLabel{{ $news->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('berita.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Berita</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Judul</label>
                                        <input type="text" name="judul" class="form-control" value="{{ $news->judul }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Foto</label>
                                        <input type="file" name="foto" class="form-control">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="3">{{ $news->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Belum ada berita tersedia.</p>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $berita->links() }}
        </div>
    </div>
</section>
@endsection
