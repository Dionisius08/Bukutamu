@extends('layouts.app')

@section('content')
                     <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Reservasi Tamu</h1>
                         <a href="/pengunjung/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-plus fa-sm text-white-50"></i> Tambah</a>
                    </div>

                    <!-- Table -->
                     <div class="div row">
                        <div class="col">
                            <div class="card shadow">
                                <div class="card-body">
                                <table class="table table-responsive table-bordered table-hovered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Tamu</th>
                                            <th>Email Tamu</th>
                                            <th>Nomor Telepon</th>
                                            <th>Tanggal Kunjungan</th>
                                            <th>Tujuan Kunjungan</th>
                                            <th>Status Reservasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    @if (count($pengunjungs)<1)
                                    <tbody>
                                        <tr>
                                            <td colspan="11">
                                                <p class="pt-3 text-center">Tidak ada data</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                    
                                    @endif
                                    <tbody>
                                        @foreach ($pengunjungs as $item)
                                                                                <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_tamu }}</td>
                                            <td>{{ $item->email_tamu }}</td>
                                            <td>{{ $item->telp }}</td>
                                            <td>{{ $item->tanggal_kunjungan }}</td>
                                            <td>{{ $item->tujuan_kunjungan }}</td>
                                            <td>{{ $item->status_reservasi }}</td>
                                            <td>
                                                <div class="class">
                                                    <a href="/pengunjung/{{ $item->id }}" class="d-inline-block mr-2 btn btn-sm btn-warning">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmationDelete-{{ $item->id }}">
                                                        <i class="fas fa-eraser"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @include(
                                        'pages.pengunjung.confirmation-delete'
                                        )
                                        @endforeach
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                     </div>
@endsection