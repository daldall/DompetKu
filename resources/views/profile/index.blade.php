@extends('layouts.app')

@section('title', 'Profil - DompetKu')
@section('body-class', 'min-vh-100')

@section('sidebar')
    @include('includes.navbar')
@endsection

@section('content')
    <div class="container-fluid py-4 px-3 px-lg-5" style="max-width: 760px;">
        <x-page-header
            eyebrow="Akun"
            title="Profil Saya"
            subtitle="Informasi akun yang terhubung dengan buku kas Anda.">
            <x-slot:actions>
                <a href="{{ route('profile.edit') }}" class="btn btn-success">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>Edit Profil</span>
                </a>
            </x-slot:actions>
        </x-page-header>

        <x-flash-alerts />

        <div class="dk-card p-4 p-sm-5">
            <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4 text-center text-sm-start">
                <div class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 border border-2"
                    style="width: 84px; height: 84px; background-color: var(--dk-brand-soft); color: var(--dk-brand-text); border-color: var(--dk-brand-text) !important;">
                    <span class="dk-display fs-2 fw-semibold">
                        {{ strtoupper(mb_substr($user->nama ?? 'U', 0, 1)) }}
                    </span>
                </div>

                <div class="flex-grow-1 min-w-0">
                    <h2 class="h4 fw-bold mb-1">{{ $user->nama }}</h2>
                    <p class="text-muted mb-0">
                        <i class="bi bi-envelope me-1" aria-hidden="true"></i>{{ $user->email }}
                    </p>

                    @if ($user->bio)
                        <hr class="my-3" style="border-color: var(--dk-border);">
                        <p class="text-muted small mb-0">{{ $user->bio }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
