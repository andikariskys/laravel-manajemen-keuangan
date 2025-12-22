@extends('templates.main')
@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat datang, <b>{{ Auth::user()->name }}</b>! 🎉</h5>
                            <p class="mb-4">
                                Kami harap Anda memiliki hari yang menyenangkan di
                                dashboard Anda. Berikut adalah ringkasan aktivitas terbaru Anda.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 col-md-12 mb-4 order-1">
            <div class="row">
                <!-- Pemasukan -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Pemasukan</span>
                            <h3 class="card-title text-success mb-2">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                    </div>
                </div>

                <!-- Pengeluaran -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/wallet-info.png') }}" class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Pengeluaran</span>
                            <h3 class="card-title text-danger mb-2">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                            <small class="text-muted">Bulan ini</small>
                        </div>
                    </div>
                </div>

                <!-- Total Saldo -->
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/cc-primary.png') }}" class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Saldo</span>
                            <h3 class="card-title mb-2">Rp {{ number_format($totalBalance, 0, ',', '.') }}</h3>
                            <small class="text-muted">Semua sumber keuangan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Transactions -->
        <div class="col-lg-12 order-2 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Transaksi Terakhir</h5>
                </div>
                <div class="card-body">
                    <ul class="p-0 m-0">

                        @foreach ($latestTransactions as $transaction)
                            <li class="d-flex mb-4 pb-1">
                                <div class="avatar flex-shrink-0 me-3">
                                    @if ($transaction->type === 'income')
                                        <span class="avatar-initial rounded bg-label-success">
                                            <i class="bx bx-plus"></i>
                                        </span>
                                    @else
                                        <span class="avatar-initial rounded bg-label-danger">
                                            <i class="bx bx-minus"></i>
                                        </span>
                                    @endif
                                </div>
                                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="me-2">
                                        <small class="text-muted d-block mb-1">{{ ucfirst($transaction->type) }} ({{ $transaction->transaction_date }})</small>
                                        <h6 class="mb-0">{{ $transaction->description }}</h6>
                                    </div>
                                    <div class="user-progress">
                                        @if ($transaction->type === 'income')
                                            <h6 class="mb-0 text-success">+ Rp {{ number_format($transaction->amount, 0, ',', '.') }}</h6>
                                        @else
                                            <h6 class="mb-0 text-danger">- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</h6>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <!--/ Transactions -->
    </div>
@endsection
