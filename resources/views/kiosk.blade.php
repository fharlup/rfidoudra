<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Presensi RFID - Kiosk Mode</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .clock-font { font-family: 'JetBrains Mono', monospace; }
        /* Animasi kustom untuk transisi yang mulus */
        .fade-enter { opacity: 0; transform: scale(0.95); }
        .fade-enter-active { opacity: 1; transform: scale(1); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-slate-100 overflow-hidden selection:bg-blue-200">

    <div class="min-h-screen flex flex-col items-center justify-center p-6 relative">
        
        <div id="standby_screen" class="w-full max-w-2xl text-center space-y-8 transition-all duration-500 opacity-100 scale-100">
            
            <div class="bg-white border-4 border-blue-600 rounded-[2rem] p-16 shadow-2xl shadow-blue-200/50">
                <h2 class="text-2xl font-bold text-blue-600 tracking-[0.5em] mb-4 uppercase">Welcome</h2>
                <div id="clock" class="clock-font text-7xl sm:text-8xl font-bold text-slate-800 tabular-nums tracking-tighter">
                    00:00:00
                </div>
                <div id="date" class="text-xl text-slate-500 font-medium mt-6 uppercase tracking-wider">
                    Memuat tanggal...
                </div>
            </div>
            
            <p class="text-slate-500 font-medium animate-pulse text-lg">Silahkan tap kartu RFID Anda pada alat scanner</p>
            
            <div class="max-w-sm mx-auto pt-2">
                <input type="text" id="rfid_input" placeholder="Atau ketik ID RFID di sini..." 
                    class="w-full text-center px-6 py-4 text-xl font-bold text-slate-700 bg-white border-2 border-slate-300 rounded-2xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all shadow-sm placeholder:font-normal placeholder:text-base" 
                    autofocus autocomplete="off">
                <p class="text-xs text-slate-400 mt-3 font-medium uppercase tracking-widest">Tekan Enter untuk konfirmasi</p>
            </div>

        </div>


        <div id="result_screen" class="absolute inset-0 flex items-center justify-center pointer-events-none fade-enter hidden">
            <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-200 pointer-events-auto">
                
                <div class="bg-blue-600 p-8 text-center text-white relative">
                    <div class="w-24 h-24 bg-blue-400/30 rounded-full mx-auto mb-4 flex items-center justify-center border-2 border-white/50 shadow-inner">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 id="res_nama" class="text-3xl font-bold truncate mb-1">Nama Pegawai</h3>
                    <p id="res_nip" class="text-blue-100 tracking-widest text-sm uppercase font-semibold">NIP: 12345678</p>
                </div>
                
                <div class="p-8 space-y-6">
                    <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                        <span class="text-slate-400 font-semibold uppercase tracking-widest text-xs">Jam Tap</span>
                        <span id="res_jam" class="clock-font text-2xl font-bold text-slate-700">00:00:00</span>
                    </div>

                    <div class="text-center pt-2">
                        <span class="text-slate-400 font-semibold uppercase tracking-widest text-xs block mb-3">Status Kehadiran</span>
                        <div id="res_status_box" class="py-4 px-6 rounded-2xl text-white text-2xl font-black tracking-widest uppercase shadow-lg transform transition-all duration-300">
                            STATUS
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <div id="error_notif" class="hidden fixed bottom-10 left-1/2 -translate-x-1/2 bg-red-600 text-white px-8 py-4 rounded-2xl shadow-xl font-bold animate-bounce uppercase tracking-wider text-sm">
            ID Kartu Tidak Dikenali!
        </div>

    </div>

    <script>
        const rfidInput = document.getElementById('rfid_input');
        const standbyScreen = document.getElementById('standby_screen');
        const resultScreen = document.getElementById('result_screen');
        const errorNotif = document.getElementById('error_notif');

        let isProcessing = false; // Mencegah tap beruntun saat pop-up masih muncul

        // 1. UPDATE JAM & TANGGAL DIGITAL SECARA REALTIME
        function updateClock() {
            const now = new Date();
            const optionsDate = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
            
            document.getElementById('clock').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
            document.getElementById('date').innerText = now.toLocaleDateString('id-ID', optionsDate);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // 2. KUNCI FOCUS INPUT (Agar kalau tidak sengaja klik di luar, fokus balik ke input)
        document.addEventListener('click', () => {
            if(!isProcessing) rfidInput.focus();
        });
        setInterval(() => {
            if(!isProcessing && document.activeElement !== rfidInput) rfidInput.focus();
        }, 2000);

        // 3. TANGKAP INPUT DARI SCANNER / KEYBOARD (Deteksi tombol Enter)
        rfidInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const scannedValue = this.value.trim();
                
                if(scannedValue !== '' && !isProcessing) {
                    processTap(scannedValue);
                }
                
                this.value = ''; // Kosongkan inputan langsung setelah ditekan enter
            }
        });

        // 4. KIRIM DATA KE BACKEND MENGGUNAKAN AJAX (Fetch API)
        async function processTap(rfidId) {
            isProcessing = true; // Kunci sistem
            rfidInput.blur(); // Hilangkan fokus sebentar

            try {
                const response = await fetch("{{ route('kiosk.tap') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ rfid_id: rfidId })
                });

                const result = await response.json();

                if (result.success) {
                    showProfile(result.data);
                } else {
                    showError(result.message);
                }
            } catch (error) {
                showError("Gagal terhubung ke server!");
                resetSystem();
            }
        }

        // 5. TAMPILKAN POP-UP PROFIL PEGAWAI
        function showProfile(data) {
            // Isi Data ke elemen HTML
            document.getElementById('res_nama').innerText = data.nama;
            document.getElementById('res_nip').innerText = "NIP: " + data.nip;
            document.getElementById('res_jam').innerText = data.waktu;
            
            const statusBox = document.getElementById('res_status_box');
            statusBox.innerText = data.status;

            // Reset warna bawaan Tailwind
            statusBox.className = "py-4 px-6 rounded-2xl text-white text-2xl font-black tracking-widest uppercase shadow-lg transform transition-all duration-300 ";
            
            // Set warna baru berdasarkan status
            if (data.status === 'TEPAT WAKTU') {
                statusBox.classList.add('bg-emerald-500', 'shadow-emerald-500/40');
            } else if (data.status === 'TERLAMBAT') {
                statusBox.classList.add('bg-rose-500', 'shadow-rose-500/40');
            } else {
                statusBox.classList.add('bg-indigo-500', 'shadow-indigo-500/40'); // Untuk absen pulang
            }

            // Jalankan Animasi Pergantian Layar
            standbyScreen.classList.remove('opacity-100', 'scale-100');
            standbyScreen.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            
            setTimeout(() => {
                resultScreen.classList.remove('hidden');
                // Beri jeda sangat kecil agar CSS transition sempat mendeteksi perubahan state
                setTimeout(() => {
                    resultScreen.classList.add('fade-enter-active');
                }, 10);
            }, 300);

            // Kembali ke layar jam setelah 4 detik
            setTimeout(() => {
                resetSystem();
            }, 4000);
        }

        // 6. TAMPILKAN NOTIFIKASI ERROR JIKA KARTU SALAH
        function showError(msg) {
            errorNotif.innerText = msg;
            errorNotif.classList.remove('hidden');
            setTimeout(() => {
                errorNotif.classList.add('hidden');
                resetSystem();
            }, 3000);
        }

        // 7. KEMBALIKAN SISTEM KE POSISI SIAP SCAN
        function resetSystem() {
            resultScreen.classList.remove('fade-enter-active');
            
            setTimeout(() => {
                resultScreen.classList.add('hidden');
                
                standbyScreen.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                standbyScreen.classList.add('opacity-100', 'scale-100');
                
                isProcessing = false;
                rfidInput.value = '';
                rfidInput.focus();
            }, 500);
        }
    </script>
</body>
</html>