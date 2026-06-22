@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-virus text-primary me-2"></i>Kelola Kategori Penyakit & Gejala</h2>
        <p class="text-muted">Kelola daftar penyakit atau gejala serta hubungkan dengan rekomendasi obat yang sesuai.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Add Category Form -->
    <div class="col-lg-4">
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-plus me-2"></i>Tambah Kategori Penyakit</h5>
            <form action="{{ route('admin.disease.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama_penyakit" class="form-label fw-semibold">Nama Penyakit / Gejala</label>
                    <input type="text" name="nama_penyakit" id="nama_penyakit" class="form-control bg-light @error('nama_penyakit') is-invalid @enderror" value="{{ old('nama_penyakit') }}" required placeholder="Contoh: Demam, Batuk, Diare">
                    @error('nama_penyakit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Keyword Sinonim</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control bg-light @error('deskripsi') is-invalid @enderror" rows="3" placeholder="Keyword pencarian, contoh: pusing, migrain, sakit kepala">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Rekomendasi Obat</label>
                    <div class="bg-light p-3 rounded-3 border border-light-subtle" style="max-height: 200px; overflow-y: auto;">
                        @forelse ($obats as $obat)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="medicines[]" value="{{ $obat->KdObat }}" id="obat_add_{{ $obat->KdObat }}">
                                <label class="form-check-label fs-7" for="obat_add_{{ $obat->KdObat }}">
                                    <span class="fw-semibold">{{ $obat->NmObat }}</span> <small class="text-muted">({{ $obat->Jenis }})</small>
                                </label>
                            </div>
                        @empty
                            <p class="text-muted fs-7 mb-0">Belum ada obat yang terdaftar.</p>
                        @endforelse
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold py-2">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Category List -->
    <div class="col-lg-8">
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4">Daftar Kategori Penyakit</h5>
            
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nama Penyakit</th>
                            <th>Deskripsi / Sinonim</th>
                            <th>Rekomendasi Obat</th>
                            <th class="text-center" style="width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $cat)
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark fs-6">{{ $cat->nama_penyakit }}</span>
                                </td>
                                <td>
                                    <span class="text-muted fs-7">{{ Str::limit($cat->deskripsi ?? '-', 60) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse ($cat->medicines as $medicine)
                                            <span class="badge bg-primary-subtle text-primary fs-8 px-2 py-1"><i class="fa-solid fa-pills me-1"></i>{{ $medicine->NmObat }}</span>
                                        @empty
                                            <span class="text-muted fs-8">Belum ada rekomendasi</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button class="btn btn-sm btn-outline-primary edit-btn" 
                                                data-id="{{ $cat->id }}"
                                                data-name="{{ $cat->nama_penyakit }}"
                                                data-description="{{ $cat->deskripsi }}"
                                                data-medicines="{{ json_encode($cat->medicines->pluck('KdObat')->toArray()) }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editDiseaseModal">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        <form action="{{ route('admin.disease.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada kategori penyakit terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Disease Modal -->
<div class="modal fade" id="editDiseaseModal" tabindex="-1" aria-labelledby="editDiseaseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-primary" id="editDiseaseModalLabel"><i class="fa-solid fa-edit me-2"></i>Edit Kategori Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_nama_penyakit" class="form-label fw-semibold">Nama Penyakit / Gejala</label>
                        <input type="text" name="nama_penyakit" id="edit_nama_penyakit" class="form-control bg-light" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_deskripsi" class="form-label fw-semibold">Deskripsi / Keyword Sinonim</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control bg-light" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rekomendasi Obat</label>
                        <div class="bg-light p-3 rounded-3 border border-light-subtle" style="max-height: 200px; overflow-y: auto;">
                            @foreach ($obats as $obat)
                                <div class="form-check mb-2">
                                    <input class="form-check-input edit-medicine-checkbox" type="checkbox" name="medicines[]" value="{{ $obat->KdObat }}" id="obat_edit_{{ $obat->KdObat }}">
                                    <label class="form-check-label fs-7" for="obat_edit_{{ $obat->KdObat }}">
                                        <span class="fw-semibold">{{ $obat->NmObat }}</span> <small class="text-muted">({{ $obat->Jenis }})</small>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 p-4 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const editButtons = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('editForm');
        const editName = document.getElementById('edit_nama_penyakit');
        const editDesc = document.getElementById('edit_deskripsi');
        const checkboxes = document.querySelectorAll('.edit-medicine-checkbox');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const desc = this.getAttribute('data-description');
                const medicines = JSON.parse(this.getAttribute('data-medicines') || '[]');

                // Set Action URL
                editForm.setAttribute('action', `/admin/disease/${id}`);
                // Populate Inputs
                editName.value = name;
                editDesc.value = desc;

                // Reset Checkboxes
                checkboxes.forEach(cb => {
                    cb.checked = medicines.includes(cb.value);
                });
            });
        });
    });
</script>
@endsection
