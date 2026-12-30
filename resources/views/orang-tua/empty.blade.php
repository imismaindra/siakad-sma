@extends('layouts.orang-tua')

@section('title', 'Portal Orang Tua')
@section('breadcrumb-parent', 'Utama')
@section('breadcrumb-current', 'Dashboard')

@section('orang-tua-content')
<div class="role-dashboard">
    <x-dashboard.intro role="Portal orang tua" heading="Data anak belum tertaut">
        <p>{{ $message ?? 'Hubungi tata usaha sekolah untuk menautkan data anak ke akun Anda.' }}</p>
        <x-slot:actions>
            <a href="mailto:tatausaha@siakad.sch.id" class="dash-button dash-button-accent">Hubungi tata usaha</a>
        </x-slot:actions>
    </x-dashboard.intro>

    <section class="card" aria-labelledby="account-heading">
        <div class="dash-panel-header"><h2 id="account-heading">Akun Anda</h2></div>
        <div class="card-body">
            <dl class="dash-account">
                <div><dt>Nama</dt><dd>{{ auth()->user()->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div>
                <div><dt>Peran</dt><dd>Orang tua / wali</dd></div>
            </dl>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="dash-button">Keluar</button>
            </form>
        </div>
    </section>
</div>
@endsection
