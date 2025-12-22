@extends('templates.main')
@section('title', 'Transaksi')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Transaksi /</span> Daftar Transaksi
    </h4>

    <a href="{{ route('transactions.create') }}" class="btn btn-primary my-3">Tambah Transaksi</a>

    <div class="card">
        <h5 class="card-header">Riwayat Transaksi</h5>

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Akun</th>
                        <th>Catatan</th>
                        <th class="text-end">Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    <!-- Transaksi 1 -->
                    <tr>
                        <td>02 Jul 2025</td>
                        <td>
                            <span class="badge bg-label-success">Pemasukan</span>
                        </td>
                        <td>Gaji</td>
                        <td>Rekening Bank</td>
                        <td>Gaji bulanan</td>
                        <td class="text-end fw-semibold text-success">
                            + Rp 5.000.000
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item text-danger" href="#">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Transaksi 2 -->
                    <tr>
                        <td>03 Jul 2025</td>
                        <td>
                            <span class="badge bg-label-danger">Pengeluaran</span>
                        </td>
                        <td>Makan</td>
                        <td>Dompet Tunai</td>
                        <td>Makan siang</td>
                        <td class="text-end fw-semibold text-danger">
                            - Rp 50.000
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item text-danger" href="#">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Transaksi 3 -->
                    <tr>
                        <td>05 Jul 2025</td>
                        <td>
                            <span class="badge bg-label-danger">Pengeluaran</span>
                        </td>
                        <td>Transportasi</td>
                        <td>Dompet Tunai</td>
                        <td>Bensin</td>
                        <td class="text-end fw-semibold text-danger">
                            - Rp 120.000
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item text-danger" href="#">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- Transaksi 4 -->
                    <tr>
                        <td>08 Jul 2025</td>
                        <td>
                            <span class="badge bg-label-danger">Pengeluaran</span>
                        </td>
                        <td>Hiburan</td>
                        <td>Rekening Bank</td>
                        <td>Nonton bioskop</td>
                        <td class="text-end fw-semibold text-danger">
                            - Rp 200.000
                        </td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                    <a class="dropdown-item text-danger" href="#">
                                        <i class="bx bx-trash me-1"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
@endsection
