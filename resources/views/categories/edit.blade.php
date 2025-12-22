@extends('templates.main')
@section('title', 'Kategori Baru')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Tambah Kategori</h5>
            <small class="text-muted">Manajemen kategori</small>
        </div>

        <div class="card-body">
            <form>
                <!-- Nama Kategori -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Nama</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-category"></i>
                            </span>
                            <input type="text" class="form-control" placeholder="Contoh: Makan, Gaji, Transportasi">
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
                            <select class="form-select">
                                <option selected disabled>Pilih jenis kategori</option>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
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
