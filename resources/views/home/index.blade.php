@extends('layouts.app')

@section('content')

{{-- ===== SECTION: OUR TEAM ===== --}}
<section class="container mt-5 pt-3 text-center">
    <h2 class="fw-bold mb-5">Our Team</h2>
    <div class="row justify-content-center g-4">
        @foreach ($teamMembers as $member)
        <div class="col-6 col-md-4 col-lg-2">
            <div class="team-card d-flex flex-column align-items-center">
                
                    <img src="{{ asset($member->foto) }}" class="team-img" alt="{{ $member->nama }}">
                
                <h6 class="fw-bold mb-1 fs-6">{{ $member->nama }}</h6>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $member->role }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- ===== SECTION: WHAT WE DO ===== --}}
<section class="container mt-5 pt-4 pb-4 text-center bg-light rounded-3">
    <h3 class="fw-bold mb-3">What We Do</h3>
    <p class="text-muted mx-auto" style="max-width: 700px;">
        Kami fokus menciptakan pengalaman digital yang mulus dan fungsional.
        Mulai dari konfigurasi server, otomatisasi sistem, pembuatan antarmuka web dan aplikasi,
        hingga penyusunan konten akademis dan pelokalan bahasa.
    </p>
</section>

{{-- ===== SECTION: OUR SERVICES ===== --}}
<section class="container mt-5 mb-5 pb-5">
    <h3 class="fw-bold text-center mb-4">Our Services</h3>
    <div class="row justify-content-center g-4">
        @foreach ($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="service-card d-flex flex-column">
                <h5 class="fw-bold fs-6 mb-3">{{ $service->title }}</h5>
                <p class="text-muted small flex-grow-1">{{ $service->description }}</p>
                <button
                    class="btn btn-primary btn-sm mt-3 w-50"
                    onclick="openServiceDetail('{{ $service->service_key }}', '{{ $service->title }}', '{{ $service->description }}')"
                >
                    Cek Detail
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- ===== MODAL: Detail Layanan ===== --}}
<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="modalTitle">Detail Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p id="modalDesc" class="text-muted mb-4"></p>
                <h6 class="fw-bold border-bottom pb-2 mb-3">Tim Ahli Kami:</h6>
                <div id="modalTeam" class="row g-3">
                    {{-- Diisi oleh JavaScript --}}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian Form Hubungi Kami -->
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center mb-4">Hubungi Kami</h2>

            <!-- Munculkan Notifikasi Jika Sukses -->
            @if(session('sukses'))
                <div class="alert alert-success">
                    {{ session('sukses') }}
                </div>
            @endif

            <!-- Form Mulai -->
            <form action="{{ route('pesan.simpan') }}" method="POST">
                @csrf <!-- Ini WAJIB ada di Laravel biar aman dari hacker -->
                
                <div class="mb-3">
                    <label class="form-label">Nama Anda</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email Anda</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Pesan / Kebutuhan Project</label>
                    <textarea name="isi_pesan" class="form-control" rows="4" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
            </form>
            <!-- Form Selesai -->

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
async function openServiceDetail(serviceKey, title, desc) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDesc').innerText = desc;

    const modalTeam = document.getElementById('modalTeam');
    modalTeam.innerHTML = '<p class="text-muted">Memuat data tim...</p>';

    try {
        // Fetch data tim dari Laravel API route
        const response = await fetch(`/api/team/${encodeURIComponent(serviceKey)}`);
        const experts = await response.json();

        modalTeam.innerHTML = '';

        if (experts.length > 0) {
            experts.forEach(member => {
                const avatarUrl = `https://ui-avatars.com/api/?name=${encodeURIComponent(member.nama)}&background=0d6efd&color=fff&size=60`;
                modalTeam.innerHTML += `
                    <div class="col-12">
                        <div class="d-flex align-items-center p-3 border rounded bg-white shadow-sm">
                            <img
                                src="${member.foto}"
                                class="rounded-circle me-3"
                                width="60" height="60"
                                alt="${member.nama}"
                                style="object-fit:cover;"
                                onerror="this.src='${avatarUrl}'"
                            >
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">${member.nama}</h6>
                                <p class="mb-1 small text-muted">${member.bio}</p>
                            </div>
                            <button class="btn btn-success btn-sm ms-3 contact-btn"
                                onclick="alert('Menghubungi ${member.nama} via WhatsApp...')">
                                Hubungi
                            </button>
                        </div>
                    </div>
                `;
            });
        } else {
            modalTeam.innerHTML = '<p class="text-muted">Tim ahli sedang tidak tersedia.</p>';
        }
    } catch (error) {
        modalTeam.innerHTML = '<p class="text-danger">Gagal memuat data tim.</p>';
    }

    var modal = new bootstrap.Modal(document.getElementById('serviceModal'));
    modal.show();
}
</script>
@endpush