@extends('layouts.app')

@section('content')
                     <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Tambah Reservasi Tamu</h1>
                    </div>

                    <div class="row">
                        <div class="col">
                            <form action="/pengunjung" method="post">
                                @csrf
                                @method('POST')
                            <div class="class card">
                                <div class="class card-body">
                                    <div class="form-group mb-4">
                                        <label for="nama_tamu">Nama</label>
                                        <input type="text" name="nama_tamu" id="nama_tamu" class="form-control @error('nama_tamu') is-invalid @enderror" value="{{ old('nama_tamu') }}">
                                        @error('nama_tamu')
                                        <span class="invalid-feedback">
                                        {{ $message }}
                                        </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="email_tamu">Email</label>
                                        <input type="text" name="email_tamu" id="email_tamu" class="form-control @error('email_tamu') is-invalid @enderror" value="{{ old(key: 'email_tamu') }}">
                                        @error('email_tamu')
                                        <span class="invalid-feedback">
                                        {{ $message }}
                                        </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="telp">Nomor Telepon</label>
                                        <input type="number" name="telp" id="telp" class="form-control">
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                                        <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan') }}">
                                        @error('tanggal_kunjungan')
                                        <span class="invalid-feedback">
                                        {{ $message }}
                                        </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="tujuan_kunjungan">Tujuan Kunjungan</label>
                                        <input type="text" name="tujuan_kunjungan" id="tujuan_kunjungan" class="form-control @error('tujuan_kunjungan') is-invalid @enderror" value="{{ old('tujuan_kunjungan') }}">
                                        @error('tujuan_kunjungan')
                                        <span class="invalid-feedback">
                                        {{ $message }}
                                        </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="status_reservasi">Status Reservasi</label>
                                        <input type="text" name="status_reservasi" id="status_reservasi" class="form-control @error('status_reservasi') is-invalid @enderror" value="{{ old('status_reservasi') }}">
                                        @error('status_reservasi')
                                        <span class="invalid-feedback">
                                        {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="d-flex justify-content-end" style="gap: 10px;">
                                        <a href="/pengunjung" class="btn btn-outline-secondary">Kembali</a>
                                        <button type="submit" class="btn btn-primary">
                                            Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
@endsection