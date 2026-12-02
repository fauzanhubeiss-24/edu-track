@extends('layouts.app')
@push('styles')@include('partials.dashboard-style')
<style>
    .profile-layout {
        display:grid;
        grid-template-columns:340px minmax(0,1fr);
        gap:24px;
        align-items:start
    }
    .profile-panel,
    .form-panel {
        background:var(--card);
        border:1px solid rgba(255,255,255,.72);
        border-radius:24px;
        box-shadow:var(--shadow);
        overflow:hidden
    }
    .profile-cover {
        height:120px;
        background:linear-gradient(135deg,#102a4c 0%,#1c4f82 100%)
    }
    .profile-body {
        padding:0 28px 28px;
        text-align:center
    }
    .profile-avatar {
        width:108px;
        height:108px;
        border-radius:28px;
        margin:-54px auto 16px;
        border:5px solid #fff;
        box-shadow:0 14px 32px rgba(20,43,80,.16);
        background:var(--orange-soft);
        display:grid;
        place-items:center;
        font-size:38px;
        font-weight:800;
        color:var(--orange)
    }
    .profile-body h2 {
        font-size:24px;
        color:var(--navy);
        font-weight:800;
        margin-bottom:4px
    }
    .profile-body p {
        font-size:13px;
        color:var(--muted);
        margin-bottom:16px;
        word-break:break-word
    }
    .role-pill {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 14px;
        border-radius:999px;
        background:var(--orange-soft);
        color:#d96808;
        font-size:12px;
        font-weight:700;
        text-transform:capitalize
    }
    .role-pill::before {
        content:"";
        width:7px;
        height:7px;
        border-radius:50%;
        background:currentColor;
        opacity:.7
    }
    .profile-meta {
        margin-top:22px;
        padding-top:20px;
        border-top:1px solid #edf2f7;
        display:grid;
        gap:12px;
        text-align:left
    }
    .meta-row {
        display:flex;
        justify-content:space-between;
        gap:12px;
        font-size:13px
    }
    .meta-row span {
        color:var(--muted)
    }
    .meta-row strong {
        color:var(--navy);
        font-weight:700
    }
    .form-panel .head {
        padding:24px 28px;
        border-bottom:1px solid #edf2f7
    }
    .form-panel .head h3 {
        font-size:20px;
        color:var(--navy);
        font-weight:800;
        margin-bottom:4px
    }
    .form-panel .head p {
        font-size:13px;
        color:var(--muted)
    }
    .form-panel .body {
        padding:28px
    }
    .field {
        margin-bottom:22px
    }
    .field label {
        display:block;
        font-size:12.5px;
        font-weight:700;
        color:#334e68;
        margin-bottom:8px
    }
    .field input[type="text"] {
        width:100%;
        padding:13px 14px;
        border:1px solid #dfe7f0;
        border-radius:12px;
        font:inherit;
        font-size:14px;
        background:#fbfdff
    }
    .field input:focus {
        outline:none;
        border-color:rgba(245,130,22,.55);
        box-shadow:0 0 0 4px rgba(245,130,22,.1);
        background:#fff
    }
    .actions-row {
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        padding-top:6px
    }
    @media(max-width:940px) {
        .profile-layout {
            grid-template-columns:1fr
        }
    }
</style>
@endpush
@section('content')
@php $initial=strtoupper(substr($user->nama ?? $user->name ?? 'U',0,1)); @endphp
<div class="app-shell">
    @include('partials.sidebar')
    <main class="main">
        @include('partials.topbar',['title'=>'Profil Saya','subtitle'=>'Kelola informasi akun Anda.'])
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        <div class="profile-layout">
            <aside class="profile-panel">
                <div class="profile-cover">
                </div>
                <div class="profile-body">
                    <div class="profile-avatar">
                        {{ $initial }}
                    </div>
                    <h2>
                        {{ $user->nama }}
                    </h2>
                    <p>
                        {{ $user->email }}
                    </p>
                    <span class="role-pill">
                        {{ $user->role ?? 'user' }}
                    </span>
                    <div class="profile-meta">
                        <div class="meta-row">
                            <span>
                                Nama
                            </span>
                            <strong>
                                {{ $user->nama }}
                            </strong>
                        </div>
                        <div class="meta-row">
                            <span>
                                Email
                            </span>
                            <strong>
                                {{ $user->email }}
                            </strong>
                        </div>
                        <div class="meta-row">
                            <span>
                                Peran
                            </span>
                            <strong style="text-transform:capitalize;">
                                {{ $user->role ?? 'user' }}
                            </strong>
                        </div>
                    </div>
                </div>
            </aside>
            <section class="form-panel">
                <div class="head">
                    <h3>
                        Edit Profil
                    </h3>
                    <p>
                        Perbarui nama profil Anda.
                    </p>
                </div>
                <div class="body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="field">
                            <label for="nama">
                                Nama
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                            @error('nama')
                            <div class="error">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="actions-row">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('beranda') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
</div>
@endsection
