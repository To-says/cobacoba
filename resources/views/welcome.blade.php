@extends('layouts.masterlayout')


@section('title', 'Beranda')

@section('content')
<div class="mt-4">

   {{-- Carousel Bootstrap --}}
<div id="carouselExampleIndicators" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner rounded-3 shadow">
        <div class="carousel-item active">
            <img src="{{ asset('uploads/slide1.jpg') }}" class="d-block w-100" alt="Slide 1">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('uploads/slide2.jpg') }}" class="d-block w-100" alt="Slide 2">
        </div>
        <div class="carousel-item">
            <img src="{{ asset('uploads/slide3_3.jpg') }}" class="d-block w-100" alt="Slide 3">
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<style>
/* ==== Carousel Style Fix ==== */
.carousel-inner img {
    height: 500px;          /* Semua gambar tinggi seragam */
    width: 100%;            /* Lebar penuh */
    object-fit: cover;      /* Biar proporsional & tidak gepeng */
    border-radius: 12px;    /* Sudut membulat (opsional) */
}

/* Untuk layar kecil (HP) */
@media (max-width: 768px) {
    .carousel-inner img {
        height: 300px;      /* Turunkan tinggi agar pas di layar kecil */
    }
}
</style>

    {{-- Card Section --}}
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('uploads/card1.jpg') }}" class="card-img-top" alt="Card 1">
                <div class="card-body">
                    <h5 class="card-title">Judul Card 1</h5>
                    <p class="card-text">Deskripsi singkat tentang isi card pertama ini.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('uploads/card2_2.jpg') }}" class="card-img-top" alt="Card 2">
                <div class="card-body">
                    <h5 class="card-title">Judul Card 2</h5>
                    <p class="card-text">Deskripsi singkat tentang isi card kedua ini.</p>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('uploads/card3_3.jpg') }}" class="card-img-top" alt="Card 3">
                <div class="card-body">
                    <h5 class="card-title">Judul Card 3</h5>
                    <p class="card-text">Deskripsi singkat tentang isi card ketiga ini.</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
