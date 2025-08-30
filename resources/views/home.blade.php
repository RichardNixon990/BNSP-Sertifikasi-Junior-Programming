@extends('layout.main')

@section('content')
    <section class="bg-light py-5 text-center">
        <div class="container">
            <h1 class="fw-bold">Selamat Datang di Website Resmi</h1>
            <h2 class="text-primary">SMK Negeri 1 Fesnuk</h2>
            <p class="lead mt-3">Sekolah unggulan dengan fasilitas lengkap, tenaga pendidik profesional, dan prestasi
                membanggakan.</p>
        </div>
    </section>

    <section id="profil" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('image/profil.jpg') }}" class="img-fluid rounded shadow" alt="Sekolah">
                </div>

               <div class="col-md-6">
                    <h3 class="fw-bold">Profil Sekolah</h3>
                    <p>
                        SMK Negeri 1 Fesnuk berdiri sejak tahun 1980. Dari dulu sampai sekarang,
                        sekolah ini tetap eksis mencetak generasi keren yang bukan hanya pintar,
                        tapi juga asik dan kreatif.
                        <br><br>
                        Fakta seru: sudah lebih dari <strong>1000 lulusan</strong> dari sini yang kini
                        menjadi <strong>programmer handal</strong> — ada yang kerja di startup, ada yang
                        di perusahaan besar, bahkan ada juga yang bisa scroll seharian!
                    </p>
                    <ul>
                        <li>Guru berpengalaman</li>
                        <li>Fasilitas lengkap</li>
                        <li>Ekstrakurikuler beragam</li>
                        <li>Prestasi akademik & non-akademik</li>
                    </ul>
                </div>

            </div>
        </div>
    </section>
@endsection
