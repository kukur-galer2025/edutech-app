@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto" data-aos="fade-up">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-black text-slate-800 tracking-tight uppercase italic">Jadwal <span class="text-indigo-600">Event.</span></h1>
        <p class="text-slate-500 mt-3 font-medium">Temukan dan jangan lewatkan jadwal event premium kami untuk meningkatkan skill Anda.</p>
    </div>

    <div class="bg-white/80 glass border border-slate-200/60 p-6 md:p-8 rounded-[2rem] shadow-xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl"></div>

        <div class="flex justify-center items-center gap-3 mb-6 relative z-20">
            <select id="monthSelect" class="bg-white/90 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-ems focus:border-ems block px-4 py-2 font-bold cursor-pointer transition-all hover:border-ems shadow-sm outline-none appearance-none pr-8 relative">
                <option value="0">Januari</option>
                <option value="1">Februari</option>
                <option value="2">Maret</option>
                <option value="3">April</option>
                <option value="4">Mei</option>
                <option value="5">Juni</option>
                <option value="6">Juli</option>
                <option value="7">Agustus</option>
                <option value="8">September</option>
                <option value="9">Oktober</option>
                <option value="10">November</option>
                <option value="11">Desember</option>
            </select>
            
            <select id="yearSelect" class="bg-white/90 border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-ems focus:border-ems block px-4 py-2 font-bold cursor-pointer transition-all hover:border-ems shadow-sm outline-none appearance-none pr-8 relative">
                @for($y = date('Y') - 1; $y <= date('Y') + 3; $y++)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div id='calendar' class="relative z-10"></div>
    </div>
</div>

<style>
    select#monthSelect, select#yearSelect {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
    }
</style>
@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var dataEvents = @json($kalender_events);

        var calendar = new FullCalendar.Calendar(calendarEl, {
            // Tampilan otomatis: listMonth di HP, dayGridMonth di Laptop
            initialView: window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: '', // Judul tengah dikosongkan karena sudah pakai Dropdown
                right: 'dayGridMonth,listMonth'
            },
            
            // Best Practice: Format 24 Jam & Cegah event bocor ke hari esok
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false 
            },
            nextDayThreshold: '00:00:00',

            buttonText: {
                today: 'Bulan Ini',
                month: 'Kalender',
                list: 'Daftar'
            },
            themeSystem: 'standard',
            events: dataEvents,
            
            eventClick: function(info) {
                if (info.event.url) {
                    window.open(info.event.url, "_self"); // Buka di tab yang sama
                    info.jsEvent.preventDefault();
                }
            },
            height: 'auto',
            windowResize: function(arg) {
                // Ubah tampilan otomatis jika ukuran layar di-resize
                if (window.innerWidth < 768) {
                    calendar.changeView('listMonth');
                } else {
                    calendar.changeView('dayGridMonth');
                }
            },
            
            // Saat kalender berubah (di-klik next/prev), dropdown ikut berubah
            datesSet: function(info) {
                var currentDate = calendar.getDate();
                document.getElementById('monthSelect').value = currentDate.getMonth();
                document.getElementById('yearSelect').value = currentDate.getFullYear();
            }
        });
        
        calendar.render();

        // Saat dropdown diubah, kalender ikut melompat ke tanggal tersebut
        function jumpToDate() {
            var month = document.getElementById('monthSelect').value;
            var year = document.getElementById('yearSelect').value;
            calendar.gotoDate(new Date(year, month, 1));
        }

        document.getElementById('monthSelect').addEventListener('change', jumpToDate);
        document.getElementById('yearSelect').addEventListener('change', jumpToDate);
    });
</script>

<style>
    /* CSS Kustom agar FullCalendar menyatu dengan tema Tailwind Edutech */
    .fc .fc-button-primary {
        background-color: #4f46e5;
        border-color: #4f46e5;
        text-transform: capitalize;
        font-weight: 600;
        border-radius: 0.75rem;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    .fc .fc-button-primary:hover {
        background-color: #4338ca;
        border-color: #4338ca;
        transform: translateY(-1px);
    }
    .fc .fc-button-primary:disabled {
        background-color: #818cf8;
        border-color: #818cf8;
    }
    .fc .fc-toolbar-title {
        font-weight: 900;
        color: #1e293b;
        text-transform: uppercase;
        font-size: 1.5rem;
        font-style: italic;
    }
    .fc-theme-standard td, .fc-theme-standard th {
        border-color: #e2e8f0;
    }
    .fc .fc-col-header-cell-cushion {
        color: #475569;
        font-weight: 700;
        padding: 12px 0;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
    }
    .fc .fc-daygrid-day-number {
        color: #64748b;
        font-weight: 600;
        padding: 8px;
    }
    .fc-event {
        cursor: pointer;
        border-radius: 6px;
        padding: 4px 6px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s;
        border: none !important;
        margin-bottom: 2px;
    }
    .fc-event:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
    }
    .fc-theme-standard .fc-scrollgrid {
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    /* Mengubah warna background "Hari Ini" agar sesuai tema EduTech */
    .fc-theme-standard .fc-day-today {
        background-color: #eef2ff !important;
    }
</style>
@endpush