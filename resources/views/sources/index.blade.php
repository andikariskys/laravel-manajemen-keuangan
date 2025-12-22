@extends('templates.main')
@section('title', 'Sumber Keuangan')

@section('content')
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Sumber Keuangan /</span> Daftar Akun
    </h4>

    <a href="{{ route('sources.create') }}" class="btn btn-primary mb-3">Tambah Sumber Keuangan</a>

    <div class="card">
        <h5 class="card-header">Sumber Keuangan</h5>

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tipe</th>
                        <th class="text-end">Saldo</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    <!-- Akun 1 -->
                    <tr>
                        <td>Rekening BCA</td>
                        <td>
                            <span class="badge bg-label-primary">Bank</span>
                        </td>
                        <td class="text-end fw-semibold">
                            Rp 7.500.000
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

                    <!-- Akun 2 -->
                    <tr>
                        <td>Dompet Tunai</td>
                        <td>
                            <span class="badge bg-label-warning">Tunai</span>
                        </td>
                        <td class="text-end fw-semibold">
                            Rp 350.000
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

                    <!-- Akun 3 -->
                    <tr>
                        <td>OVO</td>
                        <td>
                            <span class="badge bg-label-info">E-Wallet</span>
                        </td>
                        <td class="text-end fw-semibold">
                            Rp 1.200.000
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