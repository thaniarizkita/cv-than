@extends('cv.master')

@section('content')

<section id="home" class="mb-5">
<div class="card card-custom p-4 p-md-5">
<div class="row align-items-center">
<div class="col-lg-4 text-center mb-4 mb-lg-0">
<img src="{{ asset('img/' . ($biodata->link_foto ?? 'profile.jpg')) }}"
alt="{{ $biodata->nama_lengkap ?? 'Foto Profil' }}"
class="profile-img shadow-sm mb-3">

            <h2 class="fw-bold">{{ $biodata->nama_lengkap ?? 'Nama Anda' }}</h2>
            <p class="text-muted mb-4">{{ $biodata->jabatan ?? 'Jabatan Anda' }}</p>

            <ul class="list-unstyled text-start small mx-auto" style="max-width: 250px;">
                <li><i class="cute-icon fas fa-birthday-cake"></i> 
                    {{ $biodata->tempat_lahir ?? 'Tempat' }}, 
                    {{ \Carbon\Carbon::parse($biodata->tanggal_lahir)->translatedFormat('d F Y') ?? 'Tanggal Lahir' }}
                </li>
                <li><i class="cute-icon fas fa-envelope"></i> {{ $biodata->email ?? 'Email' }}</li>
                <li><i class="cute-icon fas fa-phone"></i> {{ $biodata->telepon ?? 'Telepon' }}</li>
                <li><i class="cute-icon fas fa-map-marker-alt"></i> {{ $biodata->alamat ?? 'Alamat' }}</li>
            </ul>
        </div>

        <div class="col-lg-8">
            <h1 class="section-header">Halo!</h1>
            <p class="lead">
                {{ $biodata->deskripsi_singkat ?? 'Deskripsi singkat Anda...' }}
            </p>
            
            <div class="mt-4">
                <a href="{{ route('cv.contact') }}" class="btn-kontak-saya">
                    <i class="fas fa-sparkles"></i> Kontak Saya
                </a>
            </div>
        </div>
        
    </div>
</div>


</section>

<section id="pendidikan" class="mb-5">
<h2 class="section-header"><i class="cute-icon fas fa-graduation-cap"></i> Riwayat Pendidikan</h2>
<div class="card card-custom p-4">
<div class="timeline">
@forelse ($pendidikan as $item)
<div class="timeline-item">
<h5 class="fw-bold">{{ $item->institusi }}</h5>
<span class="badge bg-secondary mb-2">{{ $item->tahun }}</span>
<p class="text-primary fw-semibold">{{ $item->jurusan }}</p>
<p class="small text-muted">{{ $item->deskripsi }}</p>
</div>
@empty
<p class="text-center text-muted">Belum ada data pendidikan.</p>
@endforelse
</div>
</div>
</section>

<section id="pengalaman" class="mb-5">
<h2 class="section-header"><i class="cute-icon fas fa-users"></i> Pengalaman Organisasi</h2>
<div class="card card-custom p-4">
<div class="timeline">
@forelse ($pengalaman as $item)
<div class="timeline-item">
<h5 class="fw-bold">{{ $item->organisasi }}</h5>
<span class="badge bg-info mb-2">{{ $item->periode }}</span>
<p class="text-danger fw-semibold">{{ $item->jabatan }}</p>
<p class="small text-muted">{{ $item->tugas_utama }}</p>
</div>
@empty
<p class="text-center text-muted">Belum ada pengalaman organisasi.</p>
@endforelse
</div>
</div>
</section>

<section id="keahlian" class="mb-5">
<h2 class="section-header"><i class="cute-icon fas fa-laptop-code"></i> Keahlian (Skills)</h2>
<div class="card card-custom p-4">
<div class="row">
@forelse ($keahlian as $kategori => $skills)
<div class="col-lg-6 mb-4">
<h5 class="fw-bold text-success">{{ $kategori }}</h5>
<hr>
@foreach ($skills as $skill)
<p class="mb-1 fw-semibold">{{ $skill->nama_skill }}</p>
<div class="progress mb-3" style="height: 10px;">
<div class="progress-bar" role="progressbar"
style="width: {{ $skill->level }}%;"
aria-valuenow="{{ $skill->level }}"
aria-valuemin="0"
aria-valuemax="100">
<span class="visually-hidden">{{ $skill->level }}%</span>
</div>
</div>
@endforeach
</div>
@empty
<p class="text-center text-muted">Belum ada data keahlian.</p>
@endforelse
</div>
</div>
</section>

@endsection