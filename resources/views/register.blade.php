@extends('layouts.app')
@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --navy:#142b50;
        --navy-dark:#0b1c33;
        --orange:#f58216;
        --orange-dark:#d96808;
        --ink:#142b50;
        --muted:#64748b;
        --line:#e2e8f2;
    }
    * {
        margin:0;
        padding:0;
        box-sizing:border-box;
    }
    body {
        min-height:100dvh;
        font-family:'Poppins',Arial,sans-serif;
        color:var(--ink);
        background:var(--navy-dark);
    }
    .auth-page {
        position:relative;
        min-height:100dvh;
        display:flex;
        flex-direction:column;
        padding:18px clamp(18px,5vw,70px) 14px;
        background:linear-gradient(100deg,rgba(9,23,42,.95) 0%,rgba(9,23,42,.84) 36%,rgba(9,23,42,.48) 68%,rgba(9,23,42,.28) 100%),url('{{ asset("images/background-sekolah.JPG") }}') center center/cover no-repeat fixed;
    }
    .auth-topbar {
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:16px;
        z-index:2;
    }
    .auth-logo {
        display:flex;
        align-items:center;
        gap:11px;
        color:#fff;
        text-decoration:none;
    }
    .auth-logo img {
        width:42px;
        height:42px;
        object-fit:contain;
        border-radius:10px;
    }
    .auth-logo span {
        font-size:20px;
        font-weight:700;
    }
    .auth-logo span b {
        color:var(--orange);
    }
    .auth-back {
        display:inline-flex;
        align-items:center;
        gap:7px;
        padding:9px 18px;
        border-radius:30px;
        border:1px solid rgba(255,255,255,.35);
        background:rgba(255,255,255,.08);
        color:#fff;
        font-size:12.5px;
        font-weight:600;
        text-decoration:none;
        transition:.3s;
    }
    .auth-back:hover {
        background:var(--orange);
        border-color:var(--orange);
    }
    .auth-back svg {
        width:15px;
        height:15px;
        fill:none;
        stroke:currentColor;
        stroke-width:2;
        stroke-linecap:round;
        stroke-linejoin:round;
    }
    .auth-main {
        flex:1;
        min-height:0;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:clamp(24px,4vw,64px);
        padding:20px 0 14px;
        z-index:2;
    }
    .auth-intro {
        max-width:560px;
        color:#fff;
    }
    .auth-label {
        display:inline-flex;
        align-items:center;
        gap:9px;
        padding:8px 14px;
        border-radius:999px;
        background:rgba(255,255,255,.08);
        border:1px solid rgba(255,255,255,.12);
        font-size:12px;
        font-weight:600;
        color:#ffd9ae;
        margin-bottom:24px;
    }
    .auth-label::before {
        content:"";
        width:8px;
        height:8px;
        border-radius:50%;
        background:var(--orange);
    }
    .auth-intro h1 {
        font-size:clamp(34px,4.2vw,52px);
        line-height:1.1;
        font-weight:700;
        margin-bottom:18px;
    }
    .auth-intro h1 span {
        color:var(--orange);
    }
    .auth-intro p {
        font-size:15px;
        line-height:1.8;
        color:rgba(255,255,255,.76);
        max-width:480px;
    }
    .auth-points {
        display:flex;
        flex-wrap:wrap;
        gap:10px;
        margin-top:20px;
    }
    .auth-point {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:9px 15px;
        border-radius:30px;
        background:rgba(255,255,255,.12);
        border:1px solid rgba(255,255,255,.18);
        font-size:12px;
        color:rgba(255,255,255,.9);
    }
    .auth-point svg {
        width:15px;
        height:15px;
        fill:none;
        stroke:var(--orange);
        stroke-width:2;
    }
    .auth-card {
        width:100%;
        max-width:440px;
        flex-shrink:0;
        padding:36px 34px 30px;
        border-radius:28px;
        background:#fff;
        border:1px solid rgba(255,255,255,.75);
        box-shadow:0 24px 60px rgba(3,12,26,.38);
    }
    .auth-card-brand {
        display:inline-flex;
        align-items:center;
        gap:10px;
        padding:8px 12px 8px 8px;
        border-radius:14px;
        background:#f8fafc;
        border:1px solid #e8eef5;
        margin-bottom:20px;
    }
    .auth-card-brand img {
        width:30px;
        height:30px;
    }
    .auth-card-brand span {
        font-size:16px;
        font-weight:700;
        color:var(--navy);
    }
    .auth-card-brand span b {
        color:var(--orange);
    }
    .auth-card-head h2 {
        font-size:clamp(26px,2.6vw,32px);
        font-weight:700;
        color:var(--navy);
        margin-bottom:6px;
    }
    .auth-card-head p {
        font-size:13px;
        color:var(--muted);
        margin-bottom:24px;
    }
    .auth-tabs {
        display:flex;
        gap:24px;
        margin-bottom:24px;
        border-bottom:1px solid #e7edf4;
    }
    .auth-tabs a {
        padding:0 2px 12px;
        font-size:14px;
        font-weight:600;
        color:var(--muted);
        text-decoration:none;
        position:relative;
    }
    .auth-tabs a.active {
        color:var(--navy);
    }
    .auth-tabs a.active::after {
        content:"";
        position:absolute;
        left:0;
        right:0;
        bottom:-1px;
        height:3px;
        background:var(--orange);
    }
    .form-row {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:12px;
    }
    .form-group {
        margin-bottom:18px;
    }
    .form-group label {
        display:block;
        font-size:12.5px;
        font-weight:600;
        color:#344563;
        margin-bottom:8px;
    }
    .form-control {
        width:100%;
        height:48px;
        padding:0 16px;
        border:1px solid #dbe4ee;
        border-radius:14px;
        background:#f8fafc;
        font:inherit;
        font-size:13.5px;
        outline:none;
    }
    .form-control:focus {
        border-color:var(--orange);
        background:#fff;
        box-shadow:0 0 0 4px rgba(245,130,22,.12);
    }
    .form-control.is-invalid {
        border-color:#dc3545;
    }
    .password-wrapper {
        position:relative;
    }
    .password-wrapper .form-control {
        padding-right:46px;
    }
    .toggle-password {
        position:absolute;
        top:50%;
        right:12px;
        transform:translateY(-50%);
        width:30px;
        height:30px;
        border:none;
        border-radius:8px;
        background:transparent;
        color:#8793a5;
        cursor:pointer;
        display:flex;
        align-items:center;
        justify-content:center;
    }
    .toggle-password svg {
        width:18px;
        height:18px;
        fill:none;
        stroke:currentColor;
        stroke-width:1.8;
    }
    .toggle-password .eye-off,
    .toggle-password.is-visible .eye-open {
        display:none;
    }
    .toggle-password.is-visible .eye-off {
        display:block;
    }
    .btn-auth {
        width:100%;
        height:50px;
        border:none;
        border-radius:14px;
        background:linear-gradient(135deg,var(--orange),#ff962e);
        color:#fff;
        font:inherit;
        font-size:14px;
        font-weight:700;
        cursor:pointer;
        box-shadow:0 10px 24px rgba(245,130,22,.28);
    }
    .auth-switch {
        margin-top:22px;
        padding-top:20px;
        border-top:1px solid #edf2f7;
        text-align:center;
        font-size:13px;
        color:var(--muted);
    }
    .auth-switch a {
        color:var(--orange);
        font-weight:600;
        text-decoration:none;
    }
    .alert {
        padding:12px 14px;
        border-radius:10px;
        font-size:12.5px;
        margin-bottom:18px;
    }
    .alert-success {
        background:#e8f5ed;
        color:#217346;
        border:1px solid #c9e9d5;
    }
    .error-message {
        margin-top:6px;
        font-size:11.5px;
        color:#dc3545;
    }
    .auth-footer {
        position:relative;
        z-index:2;
        text-align:center;
        font-size:11.5px;
        color:rgba(255,255,255,.6);
        padding-top:8px;
    }
    @media (max-width:980px) {
        .auth-main {
            justify-content:center;
        }
        .auth-intro {
            display:none;
        }
    }
    @media (max-width:520px) {
        .auth-page {
            padding:16px 14px;
        }
        .auth-back .back-text {
            display:none;
        }
        .auth-card {
            padding:28px 20px;
        }
        .form-row {
            grid-template-columns:1fr;
            gap:0;
        }
    }
</style>
@endpush
@section('content')
<div class="auth-page">
    <header class="auth-topbar">
        <a href="{{ url('/') }}" class="auth-logo">
            <img src="{{ asset('images/edutrack-logo.png') }}" alt="Logo EduTrack">
            <span>
                Edu
                <b>
                    Track.
                </b>
            </span>
        </a>
        <a href="{{ url('/') }}" class="auth-back">
            <svg viewBox="0 0 24 24">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            <span class="back-text">
                Kembali ke Beranda
            </span>
        </a>
    </header>
    <main class="auth-main">
        <div class="auth-intro">
            <div class="auth-label">
                Sistem Monitoring Akademik
            </div>
            <h1>
                Kelola Akademik Sekolah
                <br>
                Lebih Mudah Bersama
                <br>
                <span>
                    EduTrack.
                </span>
            </h1>
            <p>
                Platform digital untuk membantu memantau data siswa, nilai, kehadiran, mata pelajaran, serta pembinaan siswa dalam satu sistem yang terstruktur.
            </p>
            <div class="auth-points">
                <div class="auth-point">
                    <svg viewBox="0 0 24 24">
                        <path d="m9 12 2 2 4-4"/>
                        <circle cx="12" cy="12" r="9"/>
                    </svg>
                    Data Terpusat
                </div>
                <div class="auth-point">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                    </svg>
                    Aman &amp; Terpercaya
                </div>
                <div class="auth-point">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3v18h18M8 15l4-4 4 3 5-7"/>
                    </svg>
                    Laporan Akademik
                </div>
            </div>
        </div>
        <div class="auth-card">
            <div class="auth-card-head">
                <div class="auth-card-brand">
                    <img src="{{ asset('images/edutrack-logo.png') }}" alt="Logo EduTrack">
                    <span>
                        Edu
                        <b>
                            Track.
                        </b>
                    </span>
                </div>
                <h2>
                    Buat Akun
                </h2>
                <p>
                    Isi data di bawah untuk mulai menggunakan EduTrack.
                </p>
            </div>
            <div class="auth-tabs">
                <a href="{{ route('login') }}">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="active">
                    Daftar
                </a>
            </div>
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            <form action="{{ route('register.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">
                        Nama Lengkap
                    </label>
                    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required>
                    @error('nama')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="email">
                        Email
                    </label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">
                            Password
                        </label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                            <button type="button" class="toggle-password" data-toggle-password="password">
                                <svg class="eye-open" viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg class="eye-off" viewBox="0 0 24 24">
                                    <path d="M3 3l18 18"/>
                                    <path d="M10.6 5.1A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.3 4.2"/>
                                    <path d="M6.6 6.6A17.3 17.3 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 5.4-1.4"/>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi
                        </label>
                        <div class="password-wrapper">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                            <button type="button" class="toggle-password" data-toggle-password="password_confirmation">
                                <svg class="eye-open" viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg class="eye-off" viewBox="0 0 24 24">
                                    <path d="M3 3l18 18"/>
                                    <path d="M10.6 5.1A10.9 10.9 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.3 4.2"/>
                                    <path d="M6.6 6.6A17.3 17.3 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 5.4-1.4"/>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-auth">
                    Buat Akun
                </button>
            </form>
            <div class="auth-switch">
                Sudah mempunyai akun?
                <a href="{{ route('login') }}">
                    Masuk di sini
                </a>
            </div>
        </div>
    </main>
    <footer class="auth-footer">
        &copy; {{ date('Y') }} EduTrack &middot; SMK Wikrama Kota Bogor
    </footer>
</div>
@endsection
@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);

            if (!input) {
                return;
            }

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.classList.toggle('is-visible', show);
        });
    });
</script>
@endpush
