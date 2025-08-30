@extends('layout.main') @section('content')
    <section id="kegiatan" class="bg-light py-5">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Kegiatan Sekolah</h3>
            <div class="row"> <!-- Card 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow"> <img src="https://picsum.photos/400/250?random=1" class="card-img-top"
                            alt="Kegiatan">
                        <div class="card-body">
                            <h5 class="card-title">Upacara Bendera</h5>
                            <p class="card-text">Kegiatan rutin setiap hari Senin yang diikuti seluruh siswa dan guru.</p>
                            <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalKegiatan1"> Lihat Detail </a>
                        </div>
                    </div>
                </div> <!-- Card 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow"> <img src="https://picsum.photos/400/250?random=2" class="card-img-top"
                            alt="Kegiatan">
                        <div class="card-body">
                            <h5 class="card-title">Lomba Sains</h5>
                            <p class="card-text">Siswa berprestasi mengikuti lomba sains tingkat kota dengan hasil gemilang.
                            </p> <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalKegiatan2"> Lihat Detail </a>
                        </div>
                    </div>
                </div> <!-- Card 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow"> <img src="https://picsum.photos/400/250?random=3" class="card-img-top"
                            alt="Kegiatan">
                        <div class="card-body">
                            <h5 class="card-title">Kegiatan Pramuka</h5>
                            <p class="card-text">Ekstrakurikuler pramuka untuk melatih kedisiplinan dan kepemimpinan siswa.
                            </p> <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalKegiatan3"> Lihat Detail </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> <!-- Modal 1 -->
    <div class="modal fade" id="modalKegiatan1" tabindex="-1" aria-labelledby="modalKegiatanLabel1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKegiatanLabel1">Upacara Bendera</h5> <button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> <img src="https://picsum.photos/800/400?random=1"
                        class="img-fluid mb-3 rounded shadow" alt="Upacara">
                    <p>Upacara bendera diadakan setiap hari Senin dengan tujuan menanamkan rasa cinta tanah air dan
                        kedisiplinan bagi seluruh warga sekolah.</p>
                </div>
                <div class="modal-footer"> <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Tutup</button> </div>
            </div>
        </div>
    </div> <!-- Modal 2 -->
    <div class="modal fade" id="modalKegiatan2" tabindex="-1" aria-labelledby="modalKegiatanLabel2" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKegiatanLabel2">Lomba Sains</h5> <button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> <img src="https://picsum.photos/800/400?random=2"
                        class="img-fluid mb-3 rounded shadow" alt="Lomba Sains">
                    <p>Siswa SMA Negeri 1 Contoh berhasil meraih juara pertama dalam lomba sains tingkat kota, membawa
                        kebanggaan bagi sekolah.</p>
                </div>
                <div class="modal-footer"> <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Tutup</button> </div>
            </div>
        </div>
    </div> <!-- Modal 3 -->
    <div class="modal fade" id="modalKegiatan3" tabindex="-1" aria-labelledby="modalKegiatanLabel3" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKegiatanLabel3">Kegiatan Pramuka</h5> <button type="button"
                        class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"> <img src="https://picsum.photos/800/400?random=3"
                        class="img-fluid mb-3 rounded shadow" alt="Pramuka">
                    <p>Ekstrakurikuler pramuka aktif diikuti oleh siswa, dengan kegiatan pelatihan kepemimpinan,
                        baris-berbaris, dan perkemahan rutin setiap semester.</p>
                </div>
                <div class="modal-footer"> <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Tutup</button> </div>
            </div>
        </div>
    </div>
@endsection
