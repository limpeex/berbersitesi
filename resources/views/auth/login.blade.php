@extends('layouts.app')

@section('title', 'Giriş Yap')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-3">Giriş Yap</h1>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">E-posta</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Parola</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Giriş</button>
                    </form>

                    <div class="text-center mt-3 small text-muted">
                        Hesabın yok mu? <a href="{{ route('register') }}">Kayıt ol</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
