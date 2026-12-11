@extends('layouts.app')
@section('title', 'Ulanyjy Maglumatlary')
@section('header', 'Ulanyjylar Dolandyryşy')
@section('content')
<div class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-user text-blue-600 dark:text-blue-400"></i>
            Ulanyjy Maglumatlary:
            <span class="text-blue-600 dark:text-blue-400 font-semibold">
                #{{ $user->id }} {{ $user->name }}
            </span>
        </h1>
        <a href="{{ route('admin.users.index') }}"
            class="inline-flex items-center gap-1.5 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm font-medium transition">
            <i class="ti ti-arrow-left text-lg"></i>
            Yzyna gaýtmak
        </a>
    </div>
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/20 p-4">
            <div class="h-20 w-20 shrink-0 overflow-hidden rounded-full bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                @if($user->avatar_url)
                <img src="{{ $user->avatar_url }}"
                    alt="{{ $user->name ?? 'Avatar' }}"
                    class="h-full w-full object-cover">
                @else
                <span class="text-3xl font-bold text-blue-700 dark:text-blue-300">
                    {{ mb_strtoupper(mb_substr((string) $user->name, 0, 1)) ?: '?' }}
                </span>
                @endif
            </div>
            <div class="space-y-1">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    {{ $user->name ?: 'Görkezilmedik' }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Ulanyjy ID: #{{ $user->id }}
                </p>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30">
                    {{ $user->role ? ucfirst((string) $user->role) : 'User' }}
                </span>
            </div>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4">
                <i class="ti ti-user-circle text-blue-600 dark:text-blue-400 text-lg"></i>
                Şahsy Maglumatlar
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Ady we Familiýasy
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-user text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $user->name ?: 'Görkezilmedik' }}
                        </span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Email Salgysy
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-mail text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white break-all">
                            {{ $user->email ?: 'Görkezilmedik' }}
                        </span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Telefon Belgisi
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-phone text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $user->phone ?: 'Görkezilmedik' }}
                        </span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Ulanyjy Roly
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-shield-check text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $user->role ? ucfirst((string) $user->role) : 'User' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-5 border-t border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4">
                <i class="ti ti-settings text-blue-600 dark:text-blue-400 text-lg"></i>
                Hasap Maglumatlary
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Hasabyň Ýagdaýy
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        @if($user->is_active)
                        <i class="ti ti-circle-check text-lg text-emerald-500"></i>
                        <span class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                            Işjeň
                        </span>
                        @else
                        <i class="ti ti-circle-x text-lg text-red-500"></i>
                        <span class="text-sm font-semibold text-red-600 dark:text-red-400">
                            Işjeň däl
                        </span>
                        @endif
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Döredilen Senesi
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-calendar text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ optional($user->created_at)->format('d.m.Y H:i') ?: 'Görkezilmedik' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-5 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
            <a href="{{ route('admin.users.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl text-sm font-semibold transition">
                <i class="ti ti-arrow-left text-lg"></i>
                Yza gaýtmak
            </a>
            <a href="{{ route('admin.users.edit', $user->id) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 text-sm">
                <i class="ti ti-edit text-lg"></i>
                Ulanyjyny Üýtgetmek
            </a>
        </div>
    </div>
</div>
@endsection