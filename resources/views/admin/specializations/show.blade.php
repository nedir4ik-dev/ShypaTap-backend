@extends('layouts.app')
@section('title', 'Hünär ugry maglumatlary')
@section('header', 'Hünärler dolandyryşy')
@section('content')
<div class="w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <i class="ti ti-award text-blue-600 dark:text-blue-400"></i>
            Hünär Maglumatlary:
            <span class="text-blue-600 dark:text-blue-400 font-semibold">
                {{ $specialization->name ?: 'Görkezilmedik' }}
            </span>
        </h1>
        <a href="{{ route('admin.specializations.index') }}"
            class="inline-flex items-center gap-1.5 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm font-medium transition">
            <i class="ti ti-arrow-left text-lg"></i>
            Yzyna gaýtmak
        </a>
    </div>
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/20 p-4">
            <div class="h-20 w-20 shrink-0 rounded-2xl bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                <i class="ti ti-stethoscope text-4xl text-blue-700 dark:text-blue-300"></i>
            </div>
            <div class="space-y-1">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    {{ $specialization->name ?: 'Görkezilmedik' }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Hünär ID: #{{ $specialization->id }}
                </p>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/30">
                    Hünär ugry
                </span>
            </div>
        </div>
        <div>
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4">
                <i class="ti ti-info-circle text-blue-600 dark:text-blue-400 text-lg"></i>
                Esasy Maglumatlar
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Hünär Ady
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-stethoscope text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $specialization->name ?: 'Görkezilmedik' }}
                        </span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                        Slug
                    </label>
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                        <i class="ti ti-link text-lg text-gray-400"></i>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white break-all">
                            {{ $specialization->slug ?: '—' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-5 border-t border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4">
                <i class="ti ti-align-left text-blue-600 dark:text-blue-400 text-lg"></i>
                Hünär barada düşündiriş
            </h3>
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                <p class="text-sm text-gray-700 dark:text-gray-300 leading-7 whitespace-pre-line">
                    {{ $specialization->description ?: 'Bu hünär ugry barada düşündiriş ýok.' }}
                </p>
            </div>
        </div>
        <div class="pt-5 border-t border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2 mb-4">
                <i class="ti ti-chart-bar text-blue-600 dark:text-blue-400 text-lg"></i>
                Hünär Statistikasy
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-xl border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/20 p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            Lukman sany
                        </span>
                        <i class="ti ti-users text-2xl text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-blue-700 dark:text-blue-400">
                        {{ $specialization->doctors_count ?? 0 }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Bu hünär ugruna degişli lukmanlar
                    </p>
                </div>
            </div>
        </div>
        <div class="pt-5 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
            <a href="{{ route('admin.specializations.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl text-sm font-semibold transition">
                <i class="ti ti-arrow-left text-lg"></i>
                Yza gaýtmak
            </a>
            <a href="{{ route('admin.specializations.edit', $specialization->id) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-500/25 transition duration-200 text-sm">
                <i class="ti ti-edit text-lg"></i>
                Hünäri Üýtgetmek
            </a>
        </div>
    </div>
</div>
@endsection