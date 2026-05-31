<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Kelulusan</title> {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script> {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .glow {
            box-shadow: 0 0 40px rgba(251, 146, 60, 0.35);
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-orange-100 via-white to-orange-50 min-h-screen overflow-hidden"> {{-- Background
    Blur --}} <div class="absolute top-0 left-0 w-80 h-80 bg-orange-300 rounded-full blur-[120px] opacity-40"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-orange-400 rounded-full blur-[120px] opacity-30"></div> {{-- Main
    --}} <div class="relative z-10 min-h-screen flex items-center justify-center px-4 py-10">
        <div class="max-w-7xl w-full grid lg:grid-cols-2 gap-12 items-center"> {{-- LEFT --}} <div> {{-- Logo --}} <div
                    class="flex items-center gap-5 mb-8"> <img
                        src="{{ asset('images/smp islam al mumtaza Final Logo-03.jpg.jpeg') }}" alt="Logo Sekolah"
                        class="w-24 h-24 rounded-full object-cover shadow-2xl border-4 border-white animate-pulse">
                    <div>
                        <p class="text-orange-500 font-bold uppercase tracking-[4px] text-sm"> Tahun Ajaran 2025/2026
                        </p>
                        <h2 class="text-3xl font-extrabold text-slate-800 mt-1"> SMP Islam Al Mumtaza </h2>
                    </div>
                </div> {{-- Title --}} <h1 class="text-5xl lg:text-7xl font-black leading-tight text-slate-800">
                    Pengumuman <span class="block text-orange-500 mt-2"> Kelulusan </span> </h1> {{-- Desc --}} <p
                    class="text-slate-600 text-lg leading-relaxed mt-8 max-w-xl"> Selamat datang di portal resmi
                    pengumuman kelulusan SMP Islam Al Mumtaza. Silahkan masukkan NISN dan tanggal lahir untuk melihat
                    hasil kelulusan anda secara online. </p> {{-- Countdown --}} <div
                    class="mt-12 flex flex-wrap gap-5">
                    <div class="glass rounded-3xl p-6 w-28 text-center shadow-xl">
                        <h1 id="days" class="text-4xl font-black text-orange-500"> 00 </h1>
                        <p class="text-slate-600 text-sm mt-2"> Hari </p>
                    </div>
                    <div class="glass rounded-3xl p-6 w-28 text-center shadow-xl">
                        <h1 id="hours" class="text-4xl font-black text-orange-500"> 00 </h1>
                        <p class="text-slate-600 text-sm mt-2"> Jam </p>
                    </div>
                    <div class="glass rounded-3xl p-6 w-28 text-center shadow-xl">
                        <h1 id="minutes" class="text-4xl font-black text-orange-500"> 00 </h1>
                        <p class="text-slate-600 text-sm mt-2"> Menit </p>
                    </div>
                </div>
            </div> {{-- RIGHT --}} <div class="glass glow rounded-[40px] p-8 lg:p-12 shadow-2xl animate-float">
                <div class="text-center"> <img src="{{ asset('images/smp islam al mumtaza Final Logo-03.jpg.jpeg') }}"
                        alt="Logo Sekolah"
                        class="w-28 h-28 rounded-full object-cover mx-auto shadow-2xl border-4 border-white">
                    <h1 class="text-4xl font-extrabold text-slate-800 mt-6"> Cek Kelulusan </h1>
                    <p class="text-slate-500 mt-3"> Masukkan data anda dengan benar </p>
                </div> {{-- FORM --}} <form id="checkForm" class="mt-10 space-y-6"> @csrf {{-- NISN --}} <div> <label
                            class="text-slate-700 font-medium block mb-3"> NISN </label> <input type="text" name="nisn"
                            placeholder="Masukkan NISN"
                            class="w-full bg-orange-50 border border-orange-200 rounded-2xl p-4 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div> {{-- Tanggal --}} <div> <label class="text-slate-700 font-medium block mb-3"> Tanggal Lahir
                        </label> <input type="date" name="tanggal_lahir"
                            class="w-full bg-orange-50 border border-orange-200 rounded-2xl p-4 text-slate-700 focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div> {{-- Button --}} <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-400 transition-all duration-300 text-white font-bold p-4 rounded-2xl shadow-xl hover:scale-[1.02]">
                        Lihat Hasil Kelulusan </button> </form>
                <p class="text-center text-slate-500 text-sm mt-8"> © 2026 SMP Islam Al Mumtaza </p>
            </div>
        </div>
    </div> {{-- MODAL --}} <div id="resultModal"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 p-5">
        <div id="modalContent"
            class="bg-white rounded-[40px] max-w-2xl w-full overflow-hidden scale-75 opacity-0 transition-all duration-300">
            {{-- Header --}} <div id="resultHeader" class="p-10 text-center text-white"> <img
                    src="{{ asset('images/smp islam al mumtaza Final Logo-03.jpg.jpeg') }}"
                    class="w-28 h-28 rounded-full object-cover mx-auto border-4 border-white shadow-xl">
                <h1 id="resultTitle" class="text-5xl font-black mt-6"> </h1>
                <p id="resultSubtitle" class="text-xl mt-4"> </p>
            </div> {{-- Content --}} <div class="p-10">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-slate-500 text-sm">Nama</p>
                        <h1 id="nama" class="text-2xl font-bold text-slate-800 mt-1"></h1>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">NISN</p>
                        <h1 id="nisn" class="text-2xl font-bold text-slate-800 mt-1"></h1>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Kelas</p>
                        <h1 id="kelas" class="text-2xl font-bold text-slate-800 mt-1"></h1>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Ranking</p>
                        <h1 id="ranking" class="text-2xl font-bold text-orange-500 mt-1"></h1>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Nilai</p>
                        <h1 id="nilai" class="text-2xl font-bold text-slate-800 mt-1"></h1>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm">Predikat</p>
                        <h1 id="predikat" class="text-2xl font-bold text-green-500 mt-1"></h1>
                    </div>
                </div> {{-- Pesan --}} <div class="mt-8 bg-orange-50 border border-orange-100 rounded-3xl p-5">
                    <p id="pesan" class="text-slate-700 leading-relaxed"> </p>
                </div> {{-- Button --}} <button onclick="closeModal()"
                    class="w-full mt-8 bg-orange-500 hover:bg-orange-400 text-white font-bold p-4 rounded-2xl"> Tutup
                </button>
            </div>
        </div>
    </div> {{-- COUNTDOWN --}}
    <script> const targetDate = new Date("May 30, 2026 10:00:00").getTime(); setInterval(function () { const now = new Date().getTime(); const distance = targetDate - now; const days = Math.floor(distance / (1000 * 60 * 60 * 24)); const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)); const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)); document.getElementById("days").innerHTML = days; document.getElementById("hours").innerHTML = hours; document.getElementById("minutes").innerHTML = minutes; }, 1000); </script>
    {{-- AJAX --}}
    <script> const form = document.getElementById('checkForm'); form.addEventListener('submit', async function (e) { e.preventDefault(); const formData = new FormData(form); const button = form.querySelector('button'); button.innerHTML = 'Memproses...'; button.disabled = true; try { const response = await fetch("{{ route('cek.kelulusan') }}", { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: formData }); const result = await response.json(); button.innerHTML = 'Lihat Hasil Kelulusan'; button.disabled = false; if (result.success) { const data = result.data; document.getElementById('nama').innerHTML = data.nama; document.getElementById('nisn').innerHTML = data.nisn; document.getElementById('kelas').innerHTML = data.kelas; document.getElementById('ranking').innerHTML = '#' + data.ranking; document.getElementById('nilai').innerHTML = data.nilai_rata_rata; document.getElementById('predikat').innerHTML = data.predikat; document.getElementById('pesan').innerHTML = data.pesan ?? '-'; const header = document.getElementById('resultHeader'); header.classList.remove('bg-green-500', 'bg-red-500'); if (data.status == 'LULUS') { header.classList.add('bg-green-500'); document.getElementById('resultTitle').innerHTML = 'SELAMAT!'; document.getElementById('resultSubtitle').innerHTML = 'Anda dinyatakan LULUS'; } else { header.classList.add('bg-red-500'); document.getElementById('resultTitle').innerHTML = 'MOHON MAAF'; document.getElementById('resultSubtitle').innerHTML = 'Anda dinyatakan TIDAK LULUS'; } const modal = document.getElementById('resultModal'); const content = document.getElementById('modalContent'); modal.classList.remove('hidden'); modal.classList.add('flex'); setTimeout(() => { content.classList.remove('scale-75', 'opacity-0'); content.classList.add('scale-100', 'opacity-100'); }, 100); } else { alert(result.message); } } catch (error) { alert('Terjadi kesalahan.'); button.innerHTML = 'Lihat Hasil Kelulusan'; button.disabled = false; } }); function closeModal() { const modal = document.getElementById('resultModal'); const content = document.getElementById('modalContent'); content.classList.remove('scale-100', 'opacity-100'); content.classList.add('scale-75', 'opacity-0'); setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300); } </script>
</body>

</html>