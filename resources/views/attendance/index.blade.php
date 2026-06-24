@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card main-card">
            <div class="card-header card-header-custom">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i>Form Absensi Satpam</h4>
                        <small class="opacity-75">Departemen Security GPA</small>
                    </div>
                    <span class="badge badge-security fs-6" id="clockDisplay">{{ now()->format('H:i:s') }}</span>
                </div>
            </div>
            <div class="card-body p-4">
                <div id="alertContainer"></div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="employeeSelect" class="form-label fw-semibold">
                                <i class="bi bi-person me-1"></i> Nama Satpam
                            </label>
                            <select id="employeeSelect" class="form-select form-select-lg">
                                <option value="">-- Pilih Nama --</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-building me-1"></i> Departemen
                            </label>
                            <input type="text" id="departmentField" class="form-control form-control-lg bg-light" readonly placeholder="Pilih nama terlebih dahulu">
                        </div>

                        <div id="shiftInfo" class="d-none">
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="info-label">Shift</div>
                                        <div class="info-value" id="shiftName">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="info-label">Jam Masuk</div>
                                        <div class="info-value" id="shiftStart">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="info-label">Absen Dari</div>
                                        <div class="info-value" id="checkInFrom">-</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <div class="info-label">Batas Absen</div>
                                        <div class="info-value" id="checkInUntil">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="attendanceStatusBox" class="status-box d-none"></div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-geo-alt me-1"></i> Lokasi GPS
                            </label>
                            <div id="gpsStatus" class="form-control bg-light text-muted">
                                <i class="bi bi-hourglass-split"></i> Menunggu izin lokasi...
                            </div>
                            @if ($office)
                                <small class="text-muted">
                                    Koordinat kantor: {{ $office->latitude }}, {{ $office->longitude }}
                                    (radius {{ $office->radius_meters }}m)
                                </small>
                            @endif
                        </div>

                        <button type="button" id="btnAbsen" class="btn btn-absen w-100" disabled>
                            <i class="bi bi-check-circle me-2"></i> ABSEN SEKARANG
                        </button>
                    </div>

                    <div class="col-md-6 text-center">
                        <label class="form-label fw-semibold d-block text-start">
                            <i class="bi bi-camera me-1"></i> Foto Bukti Kehadiran
                        </label>
                        <video id="webcam" autoplay playsinline class="mb-2"></video>
                        <canvas id="photoCanvas" class="d-none"></canvas>
                        <img id="photoPreview" class="d-none mb-2" alt="Preview foto absensi">
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" id="btnCapture" class="btn btn-outline-primary" disabled>
                                <i class="bi bi-camera-fill"></i> Ambil Foto
                            </button>
                            <button type="button" id="btnRetake" class="btn btn-outline-secondary d-none">
                                <i class="bi bi-arrow-repeat"></i> Ulangi
                            </button>
                        </div>
                        <p class="text-muted small mt-2">Pastikan wajah terlihat jelas di kamera</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const employeeSelect = document.getElementById('employeeSelect');
    const departmentField = document.getElementById('departmentField');
    const shiftInfo = document.getElementById('shiftInfo');
    const attendanceStatusBox = document.getElementById('attendanceStatusBox');
    const btnAbsen = document.getElementById('btnAbsen');
    const btnCapture = document.getElementById('btnCapture');
    const btnRetake = document.getElementById('btnRetake');
    const webcam = document.getElementById('webcam');
    const photoCanvas = document.getElementById('photoCanvas');
    const photoPreview = document.getElementById('photoPreview');
    const gpsStatus = document.getElementById('gpsStatus');
    const alertContainer = document.getElementById('alertContainer');

    let currentEmployee = null;
    let capturedPhoto = null;
    let userCoords = null;
    let stream = null;

    // Live clock
    setInterval(() => {
        const now = new Date();
        document.getElementById('clockDisplay').textContent =
            now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }, 1000);

    function showAlert(message, type = 'danger') {
        alertContainer.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`;
    }

    function updateAbsenButton() {
        const canAbsen = currentEmployee
            && currentEmployee.attendance_status.is_within_window
            && !currentEmployee.attendance_status.already_checked_in
            && capturedPhoto
            && userCoords
            && btnAbsen.dataset.submitting !== 'true';

        btnAbsen.disabled = !canAbsen;
    }

    function renderAttendanceStatus(status) {
        attendanceStatusBox.classList.remove('d-none', 'status-open', 'status-closed', 'status-wait');

        if (status.already_checked_in) {
            attendanceStatusBox.classList.add('status-closed');
            attendanceStatusBox.innerHTML = '<i class="bi bi-x-circle me-2"></i><strong>Sudah Absen</strong> — Anda sudah melakukan absensi hari ini.';
        } else if (status.is_locked) {
            attendanceStatusBox.classList.add('status-closed');
            attendanceStatusBox.innerHTML = '<i class="bi bi-lock me-2"></i><strong>Absensi Ditutup</strong> — Waktu absensi sudah melewati batas tolerasi shift.';
        } else if (status.is_too_early) {
            attendanceStatusBox.classList.add('status-wait');
            attendanceStatusBox.innerHTML = '<i class="bi bi-clock me-2"></i><strong>Belum Waktunya</strong> — Absensi belum dibuka untuk shift ini.';
        } else if (status.is_within_window) {
            attendanceStatusBox.classList.add('status-open');
            attendanceStatusBox.innerHTML = '<i class="bi bi-check-circle me-2"></i><strong>Absensi Dibuka</strong> — Silakan lakukan absensi sekarang.';
        }
    }

    // Dynamic dropdown - load employee details via AJAX
    employeeSelect.addEventListener('change', async function () {
        const id = this.value;
        currentEmployee = null;
        departmentField.value = '';
        shiftInfo.classList.add('d-none');
        attendanceStatusBox.classList.add('d-none');
        updateAbsenButton();

        if (!id) return;

        try {
            const response = await fetch(`/api/employees/${id}`);
            if (!response.ok) throw new Error('Gagal memuat data karyawan');

            currentEmployee = await response.json();
            departmentField.value = currentEmployee.department;

            document.getElementById('shiftName').textContent = currentEmployee.shift.name;
            document.getElementById('shiftStart').textContent = currentEmployee.shift.start_time;
            document.getElementById('checkInFrom').textContent = currentEmployee.shift.check_in_from;
            document.getElementById('checkInUntil').textContent = currentEmployee.shift.check_in_until;

            shiftInfo.classList.remove('d-none');
            renderAttendanceStatus(currentEmployee.attendance_status);
            updateAbsenButton();
        } catch (error) {
            showAlert(error.message);
        }
    });

    // Geolocation
    if ('geolocation' in navigator) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                userCoords = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy
                };
                gpsStatus.innerHTML = `<i class="bi bi-geo-alt-fill text-success"></i> GPS aktif — Lat: ${userCoords.latitude.toFixed(6)}, Lng: ${userCoords.longitude.toFixed(6)} (±${Math.round(userCoords.accuracy)}m)`;
                gpsStatus.classList.remove('text-muted');
                updateAbsenButton();
            },
            (error) => {
                gpsStatus.innerHTML = `<i class="bi bi-exclamation-triangle text-danger"></i> Gagal mengambil lokasi: ${error.message}. Izinkan akses lokasi di browser.`;
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );
    } else {
        gpsStatus.innerHTML = '<i class="bi bi-exclamation-triangle text-danger"></i> Browser tidak mendukung Geolocation API.';
    }

    // Webcam
    async function startWebcam() {
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            });
            webcam.srcObject = stream;
            btnCapture.disabled = false;
        } catch (error) {
            showAlert('Tidak dapat mengakses kamera: ' + error.message + '. Izinkan akses kamera di browser.');
        }
    }

    btnCapture.addEventListener('click', function () {
        photoCanvas.width = webcam.videoWidth;
        photoCanvas.height = webcam.videoHeight;
        photoCanvas.getContext('2d').drawImage(webcam, 0, 0);
        capturedPhoto = photoCanvas.toDataURL('image/jpeg', 0.85);

        photoPreview.src = capturedPhoto;
        photoPreview.classList.remove('d-none');
        webcam.classList.add('d-none');
        btnRetake.classList.remove('d-none');
        btnCapture.classList.add('d-none');
        updateAbsenButton();
    });

    btnRetake.addEventListener('click', function () {
        capturedPhoto = null;
        photoPreview.classList.add('d-none');
        webcam.classList.remove('d-none');
        btnRetake.classList.add('d-none');
        btnCapture.classList.remove('d-none');
        updateAbsenButton();
    });

    // Submit attendance
    btnAbsen.addEventListener('click', async function () {
        if (!currentEmployee || !userCoords || !capturedPhoto) return;

        btnAbsen.disabled = true;
        btnAbsen.dataset.submitting = 'true';
        btnAbsen.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

        try {
            const response = await fetch('/api/attendance', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    employee_id: currentEmployee.id,
                    latitude: userCoords.latitude,
                    longitude: userCoords.longitude,
                    photo: capturedPhoto
                })
            });

            const result = await response.json();

            if (!response.ok) {
                const errors = result.errors ? Object.values(result.errors).flat().join('<br>') : (result.message || 'Gagal absensi');
                throw new Error(errors);
            }

            showAlert(`
                <strong>Absensi Berhasil!</strong><br>
                ${result.data.employee} — ${result.data.department}<br>
                Waktu: ${result.data.check_in_at} | Status: ${result.data.status}<br>
                Jarak dari kantor: ${result.data.distance_meters} m
            `, 'success');

            btnAbsen.innerHTML = '<i class="bi bi-check-circle me-2"></i> ABSEN BERHASIL';
            currentEmployee.attendance_status.already_checked_in = true;
            renderAttendanceStatus(currentEmployee.attendance_status);
        } catch (error) {
            showAlert(error.message);
            btnAbsen.innerHTML = '<i class="bi bi-check-circle me-2"></i> ABSEN SEKARANG';
            btnAbsen.dataset.submitting = 'false';
            updateAbsenButton();
        }
    });

    startWebcam();
});
</script>
@endpush
