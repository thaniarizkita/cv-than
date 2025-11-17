@extends('cv.master')

@section('content')

<section id="kontak" class="mb-5">
    <h2 class="section-header"><i class="cute-icon fas fa-comment-dots"></i> Kirim Pesan / Kontak</h2>
    <div class="card card-custom p-4 position-relative overflow-hidden">
        <!-- Efek partikel ringan untuk menarik -->
        <div class="contact-particles"></div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="animation: slideIn 0.5s ease;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="animation: slideIn 0.5s ease;">
                Pesan gagal dikirim. Mohon periksa kembali input Anda.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('cv.kirim.pesan') }}" method="POST" class="contact-form">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama" class="form-label fw-bold" style="color: var(--soft-teal);"><i class="fas fa-user"></i> Nama Anda</label>
                    <input type="text" class="form-control custom-input @error('nama') is-invalid @enderror" id="nama" name="nama" required value="{{ old('nama') }}" placeholder="Masukkan nama lengkap Anda">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label fw-bold" style="color: var(--soft-teal);"><i class="fas fa-envelope"></i> Email Anda</label>
                    <input type="email" class="form-control custom-input @error('email') is-invalid @enderror" id="email" name="email" required value="{{ old('email') }}" placeholder="contoh@email.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="subjek" class="form-label fw-bold" style="color: var(--soft-teal);"><i class="fas fa-tag"></i> Subjek</label>
                <input type="text" class="form-control custom-input @error('subjek') is-invalid @enderror" id="subjek" name="subjek" required value="{{ old('subjek') }}" placeholder="Subjek pesan Anda">
                @error('subjek') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="mb-4">
                <label for="pesan" class="form-label fw-bold" style="color: var(--soft-teal);"><i class="fas fa-comment"></i> Pesan</label>
                <textarea class="form-control custom-textarea @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="5" required placeholder="Tulis pesan Anda di sini...">{{ old('pesan') }}</textarea>
                @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-lg custom-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </button>
            </div>
        </form>
    </div>
</section>

<style>
    /* Efek partikel ringan di dalam card */
    .contact-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        overflow: hidden;
        z-index: 0;
    }

    .contact-particles::before {
        content: '';
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(178, 216, 216, 0.3);
        border-radius: 50%;
        animation: floatParticles 10s linear infinite;
        box-shadow: 
            50px 50px rgba(255, 182, 193, 0.2), 
            150px 100px rgba(178, 216, 216, 0.3), 
            250px 150px rgba(255, 182, 193, 0.2),
            350px 200px rgba(178, 216, 216, 0.3);
    }

    @keyframes floatParticles {
        0% { transform: translateY(0) translateX(0); }
        50% { transform: translateY(-20px) translateX(10px); }
        100% { transform: translateY(0) translateX(0); }
    }

    /* Animasi slide-in untuk alert */
    @keyframes slideIn {
        from { transform: translateX(-100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    /* Styling form yang menarik */
    .contact-form {
        position: relative;
        z-index: 1;
        animation: fadeInUp 1s ease-out;
    }

    .custom-input, .custom-textarea {
        border: 2px solid var(--soft-teal);
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.9);
    }

    .custom-input:focus, .custom-textarea:focus {
        border-color: var(--soft-pink);
        box-shadow: 0 0 10px rgba(255, 182, 193, 0.5);
        transform: scale(1.02);
    }

    .custom-btn {
        background: linear-gradient(45deg, var(--soft-teal), var(--soft-pink));
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 50px;
        padding: 15px 30px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        position: relative;
        overflow: hidden;
    }

    .custom-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .custom-btn:hover::before {
        left: 100%;
    }

    .custom-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        background: linear-gradient(45deg, var(--soft-pink), var(--soft-teal));
    }

    /* Animasi fade-in untuk form */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

@endsection