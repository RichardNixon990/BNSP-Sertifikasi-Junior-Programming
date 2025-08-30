@extends('layout.main')
@section('content')

<section id="kontak" class="py-5">
    <div class="container">
      <h3 class="text-center fw-bold mb-4">Hubungi Kami</h3>
      <div class="row">
        <div class="col-md-6">
          <h5>Alamat Sekolah</h5>
          <p>Jl. Pendidikan No. 123, Kota Contoh, Indonesia</p>
          <p>Email: info@sman1contoh.sch.id</p>
          <p>Telepon: (021) 1234567</p>
        </div>
        <div class="col-md-6">
          <form>
            <div class="mb-3">
              <input type="text" class="form-control" placeholder="Nama">
            </div>
            <div class="mb-3">
              <input type="email" class="form-control" placeholder="Email">
            </div>
            <div class="mb-3">
              <textarea class="form-control" rows="4" placeholder="Pesan"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
