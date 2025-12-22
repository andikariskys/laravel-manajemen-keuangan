@extends('templates.main')
@section('title', 'Edit Transaksi')

@section('content')
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Edit Transaksi</h5>
            <small class="text-muted">Pencatatan keuangan</small>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
                @csrf
                @method('PUT')
                <!-- Jenis Transaksi -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Jenis</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-transfer-alt"></i>
                            </span>
                            <select class="form-select" name="type" required>
                                <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>Pemasukan</option>
                                <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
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
                            <input type="date" class="form-control" value="{{ $transaction->transaction_date }}" name="transaction_date" required>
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
                            <select class="form-select" name="category_id" required>
                                <option disabled value="">Pilih kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $transaction->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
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
                            <select class="form-select" name="account_id" required>
                                <option disabled value="">Pilih sumber/tujuan keuangan</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}" {{ $transaction->account_id == $account->id ? 'selected' : '' }}>{{ $account->name }} - Rp. {{ number_format($account->balance, 0, ',', '.') }}</option>
                                @endforeach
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
                            <input type="number" class="form-control" placeholder="50000" name="amount" value="{{ $transaction->amount }}" required min="1000" step="1000">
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
                            <textarea class="form-control" rows="2" placeholder="Contoh: makan siang, bensin, gaji bulan Juli" name="description">{{ $transaction->description }}</textarea>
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