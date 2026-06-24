@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <div class="card main-card">
            <div class="card-header card-header-custom">
                <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Absensi Security</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Departemen</th>
                                <th>Shift</th>
                                <th>Waktu Absen</th>
                                <th>Status</th>
                                <th>Jarak (m)</th>
                                <th>Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendances->firstItem() + $loop->index }}</td>
                                    <td class="fw-semibold">{{ $attendance->employee->name }}</td>
                                    <td>{{ $attendance->employee->department->name }}</td>
                                    <td>{{ $attendance->shift->name }}</td>
                                    <td>{{ $attendance->check_in_at->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        @if ($attendance->status === 'on_time')
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Terlambat</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($attendance->distance_meters, 0) }}</td>
                                    <td>
                                        <a href="{{ asset('storage/'.$attendance->photo_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-image"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($attendances->hasPages())
                <div class="card-footer">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
