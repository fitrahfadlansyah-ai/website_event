import { Html5Qrcode } from 'html5-qrcode';
import { resetButtonLoading, setButtonLoading } from './ui';

const root = document.getElementById('qr-scanner');

if (root) {
    const scanner = new Html5Qrcode('qr-reader');
    const reader = document.getElementById('qr-reader');
    const startButton = document.getElementById('start-camera');
    const stopButton = document.getElementById('stop-camera');
    const nextButton = document.getElementById('next-scan');
    const placeholder = document.getElementById('scanner-placeholder');
    const eventSelect = document.getElementById('scan-event');
    const resultPanel = document.getElementById('scan-result');
    const resultBanner = document.getElementById('result-banner');
    const resultBody = document.getElementById('result-body');
    const manualForm = document.getElementById('manual-checkin');
    const manualInput = document.getElementById('manual-token');
    const manualButton = manualForm.querySelector('button');
    const checkInUrl = root.dataset.checkInUrl;

    let cameraActive = false;
    let processing = false;
    let pausedForResult = false;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const updateLaserDistance = () => {
        const distance = Math.max(160, (reader.clientHeight || 320) - 48);
        root.style.setProperty('--laser-distance', `${distance}px`);
    };

    const escapeHtml = (value) => {
        const entities = new Map([
            [38, '&#38;'],
            [60, '&#60;'],
            [62, '&#62;'],
            [34, '&#34;'],
            [39, "'"],
        ]);

        return String(value ?? '').replace(/[&<>"']/g, (character) => entities.get(character));
    };

    const formatDate = (value) => {
        if (!value) return '—';

        return new Intl.DateTimeFormat('id-ID', {
            dateStyle: 'medium',
            timeStyle: 'medium',
        }).format(new Date(value));
    };

    const showResult = (result) => {
        const styles = {
            success: ['bg-[#22C55E] text-[#0A0A0A]', 'Check-in berhasil'],
            already_checked_in: ['bg-[#EF4444] text-white', 'Tiket sudah digunakan'],
            wrong_event: ['bg-[#EF4444] text-white', 'Event tidak sesuai'],
            revoked: ['bg-[#EF4444] text-white', 'Tiket dicabut'],
            event_inactive: ['bg-[#EF4444] text-white', 'Event tidak aktif'],
            not_found: ['bg-[#EF4444] text-white', 'Tiket tidak ditemukan'],
            invalid_request: ['bg-[#EF4444] text-white', 'Permintaan tidak valid'],
            session_expired: ['bg-[#DC2626] text-white', 'Sesi berakhir'],
            server_error: ['bg-[#DC2626] text-white', 'Kesalahan server'],
            network_error: ['bg-[#DC2626] text-white', 'Koneksi bermasalah'],
        };

        const [bannerClass, title] = styles[result.status] ?? styles.server_error;
        const ticket = result.ticket;

        resultBanner.className = `border-b-2 border-[#0A0A0A] px-5 py-4 font-display uppercase tracking-[0.1em] ${bannerClass}`;
        resultBanner.innerHTML = `<p class="text-xs font-extrabold uppercase tracking-[0.18em] opacity-90">${escapeHtml(title)}</p><p class="mt-1 text-sm font-extrabold normal-case tracking-normal">${escapeHtml(result.message)}</p>`;

        if (ticket) {
            resultBody.innerHTML = `
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div class="col-span-2"><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Tamu</dt><dd class="mt-1 font-extrabold text-slate-900">${escapeHtml(ticket.name)}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Gamer tag</dt><dd class="mt-1 font-bold text-slate-700">${escapeHtml(ticket.gamer_tag || '—')}</dd></div>
                    <div><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Event</dt><dd class="mt-1 font-bold text-slate-700">${escapeHtml(ticket.event)}</dd></div>
                    <div class="col-span-2"><dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-500">Waktu check-in</dt><dd class="mt-1 font-bold text-slate-700">${escapeHtml(formatDate(ticket.checked_in_at))}</dd></div>
                </dl>`;
        } else {
            resultBody.innerHTML = '<p class="text-sm font-medium text-slate-500">Periksa token dan coba kembali.</p>';
        }

        resultPanel.classList.remove('hidden', 'scan-result-success', 'scan-result-error');
        void resultPanel.offsetWidth;
        resultPanel.classList.add(result.status === 'success' ? 'scan-result-success' : 'scan-result-error');
    };

    const pauseCamera = () => {
        if (!cameraActive || pausedForResult) return;

        try {
            scanner.pause(true);
            pausedForResult = true;
        } catch (error) {
            // Scanner may already be stopped by the browser.
        }
    };

    const resumeCamera = () => {
        if (!cameraActive) return;

        resultPanel.classList.add('hidden');
        nextButton.classList.add('hidden');

        try {
            scanner.resume();
            pausedForResult = false;
        } catch (error) {
            showResult({
                status: 'server_error',
                message: 'Kamera tidak dapat dilanjutkan. Aktifkan ulang kamera.',
            });
        }
    };

    const checkIn = async (token) => {
        const normalizedToken = token.trim();

        if (processing || !normalizedToken) return;

        processing = true;
        setButtonLoading(manualButton);
        pauseCamera();

        try {
            const response = await fetch(checkInUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    token: normalizedToken,
                    event_id: eventSelect.value || null,
                }),
            });

            const contentType = response.headers.get('content-type') ?? '';
            const redirectedToLogin = response.redirected && response.url.includes('/login');
            let result;

            if (contentType.includes('application/json')) {
                result = await response.json();
            } else if (redirectedToLogin || [401, 403, 419].includes(response.status)) {
                result = {
                    status: 'session_expired',
                    message: 'Sesi Anda berakhir. Silakan masuk kembali sebelum melanjutkan scan.',
                };
            } else {
                result = {
                    status: 'server_error',
                    message: `Server mengembalikan status ${response.status}. Silakan coba lagi.`,
                };
            }

            if (!result.status) {
                result = {
                    status: 'invalid_request',
                    message: result.message ?? 'Data scan tidak valid.',
                };
            }

            showResult(result);

            if (result.status === 'session_expired') {
                await stopCamera();
            } else if (cameraActive) {
                pauseCamera();
                nextButton.classList.remove('hidden');
            }
        } catch (error) {
            showResult({
                status: 'network_error',
                message: 'Tidak dapat menghubungi server. Periksa koneksi Anda.',
            });

            if (cameraActive) {
                pauseCamera();
                nextButton.classList.remove('hidden');
            }
        } finally {
            processing = false;
            resetButtonLoading(manualButton);
        }
    };

    const startCamera = async () => {
        try {
            if (!window.isSecureContext) {
                throw new Error('Kamera membutuhkan konteks aman (HTTPS).');
            }

            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera.');
            }

            startButton.disabled = true;
            placeholder.classList.add('hidden');

            const availableWidth = reader.clientWidth || 300;
            const qrSize = Math.max(180, Math.min(300, Math.floor(availableWidth * 0.75)));

            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: qrSize, height: qrSize }, aspectRatio: 1 },
                (decodedText) => checkIn(decodedText),
                () => {},
            );

            updateLaserDistance();
            cameraActive = true;
            pausedForResult = false;
            startButton.classList.add('hidden');
            stopButton.classList.remove('hidden');
        } catch (error) {
            startButton.disabled = false;
            placeholder.classList.remove('hidden');
            showResult({
                status: 'network_error',
                message: error.message || 'Kamera tidak dapat diakses. Pastikan izin kamera aktif dan gunakan HTTPS.',
            });
        }
    };

    const stopCamera = async () => {
        if (!cameraActive) return;

        try {
            await scanner.stop();
            scanner.clear();
        } catch (error) {
            // Scanner may already be stopped by the browser.
        }

        cameraActive = false;
        pausedForResult = false;
        placeholder.classList.remove('hidden');
        startButton.disabled = false;
        startButton.classList.remove('hidden');
        stopButton.classList.add('hidden');
        nextButton.classList.add('hidden');
    };

    startButton.addEventListener('click', startCamera);
    stopButton.addEventListener('click', stopCamera);
    nextButton.addEventListener('click', resumeCamera);

    manualForm.addEventListener('submit', (event) => {
        event.preventDefault();
        checkIn(manualInput.value);
        manualInput.value = '';
    });

    window.addEventListener('resize', updateLaserDistance);
    window.addEventListener('beforeunload', stopCamera);
}
