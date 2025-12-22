@extends('templates.main')
@section('title', 'Ubah Sumber Keuangan')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Ubah Sumber Keuangan</h5>
            <small class="text-muted">Akun / Dompet</small>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('accounts.update', $account->id) }}">
                @csrf
                @method('PUT')
                <!-- Nama Sumber Keuangan -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Nama</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-wallet"></i>
                            </span>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Rekening BCA, Dompet Tunai" value="{{ old('name', $account->name) }}" required>
                        </div>
                    </div>
                </div>

                <!-- Tipe Sumber -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Tipe</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">
                                <i class="bx bx-credit-card"></i>
                            </span>
                            <select name="type" class="form-select" required>
                                <option disabled value="">Pilih tipe sumber</option>
                                <option value="bank" {{ old('type', $account->type) == 'bank' ? 'selected' : '' }}>Bank</option>
                                <option value="cash" {{ old('type', $account->type) == 'cash' ? 'selected' : '' }}>Tunai</option>
                                <option value="ewallet" {{ old('type', $account->type) == 'ewallet' ? 'selected' : '' }}>E-Wallet</option>
                                <option value="other" {{ old('type', $account->type) == 'other' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Saldo Awal -->
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label">Saldo Awal</label>
                    <div class="col-sm-10">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="balance" class="form-control text-end" placeholder="0" value="{{ old('balance', $account->balance) }}" min="0" step="1000" required>
                        </div>
                        <small class="text-muted">
                            Opsional. Gunakan 0 jika tidak ada saldo awal.
                        </small>
                    </div>
                </div>

                <!-- Submit -->
                <div class="row justify-content-end">
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">
                            Simpan Sumber Keuangan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
