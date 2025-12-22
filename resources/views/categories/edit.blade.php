@extends('templates.main')
@section('title', 'Kategori Baru')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Tambah Kategori</h5>
            <small class="text-muted">Manajemen kategori</small>
        </div>

        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <!-- Nama Kategori -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Nama</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-category"></i>
                            </span>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Makan, Gaji, Transportasi" value="{{ old('name', $category->name) }}">
                        </div>
                    </div>
                </div>

                <!-- Jenis Kategori -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Jenis</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-transfer-alt"></i>
                            </span>
                            <select class="form-select" name="type" required>
                                <option disabled value="">Pilih jenis kategori</option>
                                <option value="income" {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="expense" {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="row justify-content-end">
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">
                            Simpan Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
