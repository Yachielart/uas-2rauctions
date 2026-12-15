@extends('frontend.layouts.app')

@section('title', 'Profil Saya - 2RAuctions')

@section('content')
@php
    $initial = strtoupper(mb_substr($user->name ?? $user->username ?? 'U', 0, 1));
    $auctionsCount = method_exists($user, 'auctions') ? $user->auctions()->count() : 0;
    $bidsCount = method_exists($user, 'bids') ? $user->bids()->count() : 0;
    $hasPasswordError = $errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation');
@endphp

<style>
    .profile-page-wrap {
        padding-top: 32px;
        padding-bottom: 56px;
    }
    .profile-grid-row {
        display: flex;
        flex-direction: column;
        gap: 24px;
        align-items: stretch;
    }
    @media (min-width: 992px) {
        .profile-grid-row {
            flex-direction: row;
            align-items: flex-start;
        }
        .profile-col-left {
            flex: 0 0 34%;
            max-width: 34%;
        }
        .profile-col-right {
            flex: 1 1 66%;
            max-width: 66%;
        }
    }
    .profile-card-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 28px;
    }
    .profile-avatar-circle {
        width: 84px;
        height: 84px;
        border-radius: 9999px;
        background-color: #dcfce7;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        line-height: 1;
        margin: 0 auto 14px auto;
    }
    .profile-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 20px;
    }
    .profile-stat-box {
        background-color: #f3f4f6;
        border-radius: 8px;
        padding: 14px 12px;
        text-align: center;
    }
</style>

<section class="profile-page-wrap">
    <div class="container">
        <div style="margin-bottom: 24px;">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900" style="margin-bottom: 4px;">Profil Saya</h1>
            <p class="text-sm text-gray-500" style="margin-bottom: 0;">Lihat ringkasan akun dan ubah data Anda.</p>
        </div>

        @if (session('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm" style="padding: 12px 16px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-grid-row">
            <!-- Ringkasan Akun (Kiri) -->
            <aside class="profile-col-left profile-card-box">
                <div style="text-align: center;">
                    <div class="profile-avatar-circle">{{ $initial }}</div>
                    <h4 class="text-lg font-bold text-gray-900" style="margin-bottom: 4px; word-break: break-word;">{{ $user->name }}</h4>
                    <div class="text-sm text-gray-600" style="word-break: break-word;">{{ '@' . $user->username }}</div>
                    <div class="text-sm text-gray-500" style="margin-top: 2px; word-break: break-word;">{{ $user->email }}</div>
                </div>

                <div class="profile-stat-grid">
                    <div class="profile-stat-box">
                        <div class="text-xl font-bold text-gray-900">{{ $auctionsCount }}</div>
                        <div class="text-xs text-gray-600" style="margin-top: 2px;">Lelang saya</div>
                    </div>
                    <div class="profile-stat-box">
                        <div class="text-xl font-bold text-gray-900">{{ $bidsCount }}</div>
                        <div class="text-xs text-gray-600" style="margin-top: 2px;">Penawaran saya</div>
                    </div>
                </div>

                <div style="border-top: 1px solid #e5e7eb; margin-top: 22px; padding-top: 16px; display: flex; justify-content: space-between; align-items: center; font-size: 14px;">
                    <span class="text-gray-500">Bergabung sejak</span>
                    <span class="text-gray-900 font-semibold">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
                </div>
            </aside>

            <!-- Form Edit Profil & Ganti Password (Kanan) -->
            <div class="profile-col-right profile-card-box">
                <div style="margin-bottom: 24px;">
                    <ul class="nav nav-pills-light" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link {{ $hasPasswordError ? '' : 'active' }}" id="tab-data"
                                data-bs-toggle="pill" data-bs-target="#panel-data" role="tab"
                                aria-controls="panel-data" aria-selected="{{ $hasPasswordError ? 'false' : 'true' }}">
                                Edit Profil
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link {{ $hasPasswordError ? 'active' : '' }}" id="tab-password"
                                data-bs-toggle="pill" data-bs-target="#panel-password" role="tab"
                                aria-controls="panel-password" aria-selected="{{ $hasPasswordError ? 'true' : 'false' }}">
                                Ganti Password
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content">
                    <!-- Panel Edit Profil -->
                    <div class="tab-pane fade {{ $hasPasswordError ? '' : 'show active' }}" id="panel-data" role="tabpanel" aria-labelledby="tab-data">
                        <form action="{{ route('profile.update') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Nama lengkap</label>
                                <input type="text" id="name" name="name" autocomplete="name" required
                                    value="{{ old('name', $user->name) }}"
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base {{ $errors->has('name') ? 'border-red-600' : 'border-gray-300' }}"
                                    style="padding: 10px 14px;">
                                @error('name')
                                    <p class="text-red-600 text-xs" style="margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="username" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Username</label>
                                <input type="text" id="username" name="username" autocomplete="username" required
                                    value="{{ old('username', $user->username) }}"
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base {{ $errors->has('username') ? 'border-red-600' : 'border-gray-300' }}"
                                    style="padding: 10px 14px;">
                                @error('username')
                                    <p class="text-red-600 text-xs" style="margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Email</label>
                                <input type="email" id="email" name="email" autocomplete="email" required
                                    value="{{ old('email', $user->email) }}"
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base {{ $errors->has('email') ? 'border-red-600' : 'border-gray-300' }}"
                                    style="padding: 10px 14px;">
                                @error('email')
                                    <p class="text-red-600 text-xs" style="margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="margin-top: 4px;">
                                <button type="submit" class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:text-white hover:bg-green-700 hover:border-green-700 active:bg-green-700 active:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300">
                                    Simpan perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Panel Ganti Password -->
                    <div class="tab-pane fade {{ $hasPasswordError ? 'show active' : '' }}" id="panel-password" role="tabpanel" aria-labelledby="tab-password">
                        <form action="{{ route('password.update') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Password saat ini</label>
                                <input type="password" id="current_password" name="current_password" autocomplete="current-password" required
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base {{ $errors->has('current_password') ? 'border-red-600' : 'border-gray-300' }}"
                                    style="padding: 10px 14px;">
                                @error('current_password')
                                    <p class="text-red-600 text-xs" style="margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Password baru</label>
                                <input type="password" id="password" name="password" autocomplete="new-password" required
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base {{ $errors->has('password') ? 'border-red-600' : 'border-gray-300' }}"
                                    style="padding: 10px 14px;">
                                @error('password')
                                    <p class="text-red-600 text-xs" style="margin-top: 4px;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-800" style="margin-bottom: 6px;">Ulangi password baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required
                                    class="border text-gray-900 rounded-lg focus:shadow-[0_0_0_.25rem_rgba(10,173,10,.25)] focus:ring-green-600 focus:ring-0 focus:border-green-600 block w-full text-base border-gray-300"
                                    style="padding: 10px 14px;">
                            </div>

                            <label class="inline-flex items-center gap-2 text-sm text-gray-700" style="cursor: pointer;">
                                <input type="checkbox" class="rounded border-gray-300 text-green-600 focus:ring-green-600"
                                    onchange="this.form.querySelectorAll('input[autocomplete$=password]').forEach(i => i.type = this.checked ? 'text' : 'password')">
                                Tampilkan password
                            </label>

                            <div style="margin-top: 4px;">
                                <button type="submit" class="btn inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:text-white hover:bg-green-700 hover:border-green-700 active:bg-green-700 active:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300">
                                    Ubah password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection