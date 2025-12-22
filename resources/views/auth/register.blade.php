@extends('templates.auth')
@section('title', 'Register')

@section('content')
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Register Card -->
            <div class="card">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center">
                        <a href="{{ url('/') }}" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <img src="{{ asset('assets/img/favicon/favicon.ico') }}" alt="" style="height: 25px;">
                            </span>
                            <span class="app-brand-text demo text-body fw-bolder text-capitalize">CatatanKeuangan</span>
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-2">Daftar Akun,</h4>
                    <p class="mb-4">Silakan daftar untuk melanjutkan ke CatatanKeuangan</p>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="mb-3" action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-capitalize">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Masukkan nama Anda" autofocus="" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-capitalize">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label text-capitalize" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password"
                                    placeholder="············" aria-describedby="password" required>
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>

                        <button class="btn btn-primary d-grid w-100">Daftar Sekarang</button>
                    </form>

                    <p class="text-center">
                        <span>Sudah memiliki akun?</span>
                        <a href="{{ route('login') }}">
                            <span>Masuk</span>
                        </a>
                    </p>
                </div>
            </div>
            <!-- Register Card -->
        </div>
    </div>
@endsection