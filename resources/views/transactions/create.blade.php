@extends('templates.main')
@section('title', 'Transaksi Baru')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Tambah Transaksi</h5>
            <small class="text-muted">Pencatatan keuangan</small>
        </div>

        <div class="card-body">
            <form>
                <!-- Jenis Transaksi -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Jenis</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-transfer-alt"></i>
                            </span>
                            <select class="form-select">
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tanggal -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Tanggal</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-calendar"></i>
                            </span>
                            <input type="date" class="form-control" value="2025-07-10">
                        </div>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Kategori</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-category"></i>
                            </span>
                            <select class="form-select">
                                <option selected disabled>Pilih kategori</option>
                                <option>Makan</option>
                                <option>Transportasi</option>
                                <option>Hiburan</option>
                                <option>Gaji</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Sumber Keuangan -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Akun</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-wallet"></i>
                            </span>
                            <select class="form-select">
                                <option selected disabled>Pilih sumber keuangan</option>
                                <option>Dompet Tunai</option>
                                <option>Rekening Bank</option>
                                <option>E-Wallet</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Jumlah -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Jumlah</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" placeholder="50000">
                        </div>
                        <div class="form-text">Masukkan nominal tanpa titik atau koma</div>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Catatan</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-note"></i>
                            </span>
                            <textarea class="form-control" rows="2" placeholder="Contoh: makan siang, bensin, gaji bulan Juli"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="row justify-content-end">
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">
                            Simpan Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
