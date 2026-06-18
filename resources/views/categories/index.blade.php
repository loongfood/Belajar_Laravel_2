@extends('layouts.master')
@section('title', 'Daftar Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-tags text-primary me-2"></i>Daftar Kategori
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Kategori</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:.88rem;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3 border-0">#</th>
                        <th class="py-3 border-0">Nama Kategori</th>
                        <th class="py-3 border-0">Slug</th>
                        <th class="py-3 border-0">Deskripsi</th>
                        <th class="py-3 border-0 text-center">Jumlah Produk</th>
                        <th class="py-3 border-0 text-center">Status</th>
                        <th class="py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 text-muted">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>
                        <td class="py-3 fw-semibold">{{ $category->name }}</td>
                        <td class="py-3">
                            <code class="text-muted small">{{ $category->slug }}</code>
                        </td>
                        <td class="py-3 text-muted">
                            {{ \Illuminate\Support\Str::limit($category->description, 50) ?: '-' }}
                        </td>
                        <td class="py-3 text-center">
                            <span class="badge bg-primary rounded-pill">
                                {{ $category->products_count }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-count="{{ $category->products_count }}"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            <div class="fw-semibold">Belum ada kategori</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($categories->hasPages())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4">
        <div class="text-muted small">
            Menampilkan <strong>{{ $categories->firstItem() }}</strong> –
            <strong>{{ $categories->lastItem() }}</strong> dari
            <strong>{{ $categories->total() }}</strong> kategori
        </div>
        {{ $categories->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{--  6. Konfirmasi hapus Bootstrap Modal --}}
{{--  8. Constraint: nonaktif jika ada produk aktif --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah kamu yakin ingin menghapus kategori
                    <strong id="modalCategoryName" class="text-danger"></strong>?
                </p>
                <div id="modalWarning" class="alert alert-warning d-none mb-0">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Kategori ini masih memiliki
                    <strong id="modalProductCount"></strong> produk aktif.
                    Hapus atau pindahkan produk terlebih dahulu.
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="btnDelete" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (e) {
        const btn   = e.relatedTarget;
        const id    = btn.getAttribute('data-id');
        const name  = btn.getAttribute('data-name');
        const count = parseInt(btn.getAttribute('data-count'));

        document.getElementById('modalCategoryName').textContent = name;
        document.getElementById('deleteForm').action = `/categories/${id}`;

        const warning   = document.getElementById('modalWarning');
        const btnDelete = document.getElementById('btnDelete');

        if (count > 0) {
            warning.classList.remove('d-none');
            document.getElementById('modalProductCount').textContent = count;
            btnDelete.disabled = true;
        } else {
            warning.classList.add('d-none');
            btnDelete.disabled = false;
        }
    });

    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4000);
</script>
@endpush
