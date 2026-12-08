@extends('layouts.app')
@section('title', 'Calendar View')

@section('content')

    <style>
        @keyframes gentleBounceDown {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(5px);
            }
        }
        .animate-arrow-down {
            animation: gentleBounceDown 1.3s ease-in-out infinite;
        }
        .edge-scroll-cue {
            position: fixed;
            right: 16px;
            top: 52%;
            transform: translateY(-50%);
            z-index: 45;
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 6px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .edge-scroll-cue:hover {
            transform: translateY(-50%) translateX(-2px);
        }
        .edge-scroll-cue.is-hidden {
            opacity: 0;
            pointer-events: none;
            transform: translateY(-50%) translateX(16px);
        }
    </style>

    <x-hero-banner 
        title="Calendar View"
        subtitle="View all room bookings in a beautiful calendar layout."
        :label="'Booking Overview · ' . now()->format('l, d F Y')">
    </x-hero-banner>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6 items-start">
        
        {{-- Kalendar Bulanan --}}
        <div class="modern-card overflow-hidden animate-fade-in-up">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-5 border-b border-[#eef1f8]"
                 style="background: linear-gradient(180deg, #fafbff 0%, #ffffff 100%);">
                <div class="flex items-center gap-4">
                    <h2 id="current-month" class="text-xl font-extrabold text-[#0f1419] tracking-tight">Loading...</h2>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="today-btn" class="hidden md:inline-flex items-center gap-1.5 py-1.5 pl-2 pr-3.5 rounded-lg bg-white border border-[#e2e7f0] text-xs font-bold text-[#475569] transition-all duration-200 hover:bg-purple-50 hover:border-purple-500/40 hover:text-purple-700 cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Today
                        </button>
                        <button type="button" id="prev-month" class="p-2 rounded-lg bg-white border border-[#e2e7f0] text-[#64748b] transition-all duration-200 hover:bg-purple-50 hover:border-purple-500/40 hover:text-purple-700 cursor-pointer">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button type="button" id="next-month" class="p-2 rounded-lg bg-white border border-[#e2e7f0] text-[#64748b] transition-all duration-200 hover:bg-purple-50 hover:border-purple-500/40 hover:text-purple-700 cursor-pointer">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="hidden md:flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Has Booking
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#fafbff] border border-[#e2e7f0] text-xs font-bold text-[#64748b]">
                        <span class="h-2 w-2 rounded-full bg-[#cbd2e0]"></span>
                        Available
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-7 border-b border-[#eef1f8]" style="background: #fafbff;">
                @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                    <div class="px-3.5 py-3 flex items-center justify-center sm:justify-between border-r border-[#eef1f8] last:border-r-0">
                        <span class="hidden sm:inline text-xs font-bold text-[#94a3b8] uppercase tracking-widest">{{ $day }}</span>
                        <span class="sm:hidden text-xs font-bold text-[#94a3b8] uppercase">{{ substr($day, 0, 1) }}</span>
                    </div>
                @endforeach
            </div>

            <div id="calendar-grid" class="grid grid-cols-7"></div>

            <div class="px-6 py-4 border-t border-[#eef1f8] text-xs text-[#94a3b8] font-medium flex items-center gap-2" style="background: #fafbff;">
                <svg class="h-3.5 w-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                <span>Click a date to view bookings and available rooms below</span>
            </div>
        </div>

        {{-- Panel Kanan: Senarai Tempahan Pada Tarikh Dipilih --}}
        <div class="space-y-4 animate-fade-in-up animate-fade-in-up-delay-1 lg:sticky lg:top-24">
            <div class="modern-card px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="icon-container h-10 w-10" style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(99, 102, 241, 0.08));">
                        <svg class="h-4 w-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5"/>
                        </svg>
                    </div>
                    <h3 id="selected-date-title" class="text-base font-bold text-[#0f1419]">Bookings on --</h3>
                </div>
            </div>

            <div id="bookings-list" class="space-y-3 max-h-[600px] overflow-y-auto pr-1"></div>
        </div>
    </div>

    {{-- Bahagian Bawah: Available Rooms (7:00 AM - 6:00 PM) pada Tarikh Dipilih --}}
    <div id="available-rooms-wrapper" style="margin-top: 2.75rem; padding-top: 2rem; border-top: 1px solid #eef1f8;" class="animate-fade-in-up hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700 mb-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Operating Hours: 7:00 AM – 6:00 PM
                </div>
                <h2 id="available-rooms-heading" class="text-2xl font-extrabold text-[#0f1419] tracking-tight">
                    Available Rooms
                </h2>
                <p class="text-sm text-[#64748b] mt-0.5">Select an available room below to proceed with your booking for this date.</p>
            </div>
        </div>

        <div id="available-rooms-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    </div>

    <button type="button" id="edge-scroll-cue" onclick="scrollToAvailableRooms()" class="edge-scroll-cue is-hidden" title="Scroll down to view available rooms" style="gap: 8px; right: 20px;">
        <span style="font-size: 15px; line-height: 1.2;" class="font-extrabold text-purple-600 hover:text-purple-800 whitespace-nowrap" id="edge-scroll-text">
            Available Rooms
        </span>
        <svg style="width: 22px; height: 22px;" class="text-purple-600 animate-arrow-down flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </button>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookingsApiUrl = @json(route('calendar.bookings'));
    let currentDate = new Date();
    let selectedDate = new Date();
    let hasAvailableRoomsBelow = false;
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    window.scrollToAvailableRooms = function() {
        const target = document.getElementById('available-rooms-wrapper');
        if (target && !target.classList.contains('hidden')) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    function updateEdgeCueVisibility() {
        const cue = document.getElementById('edge-scroll-cue');
        const target = document.getElementById('available-rooms-wrapper');
        if (!cue || !target || !hasAvailableRoomsBelow || target.classList.contains('hidden')) {
            if (cue) cue.classList.add('is-hidden');
            return;
        }

        const rect = target.getBoundingClientRect();
        if (rect.top <= window.innerHeight - 160) {
            cue.classList.add('is-hidden');
        } else {
            cue.classList.remove('is-hidden');
        }
    }

    window.addEventListener('scroll', updateEdgeCueVisibility, { passive: true });
    window.addEventListener('resize', updateEdgeCueVisibility, { passive: true });

    function formatDateStr(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        document.getElementById('current-month').textContent = monthNames[month] + ' ' + year;
        
        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);
        const daysInMonth = lastDay.getDate();
        const startingDay = firstDay.getDay();
        const prevLastDay = new Date(year, month, 0).getDate();
        
        let html = '';
        let dayCount = 1;
        let nextMonthDay = 1;
        
        for (let i = 0; i < 42; i++) {
            if (i < startingDay) {
                const day = prevLastDay - startingDay + i + 1;
                html += `<div class="px-3.5 py-3 border-b border-r border-[#eef1f8] min-h-[80px] lg:min-h-[100px] flex flex-col items-center sm:items-start transition-all" style="background: #fafbff;">
                    <span class="text-xs font-semibold text-[#cbd2e0] flex items-center justify-center w-7 h-7 rounded-full">${day}</span>
                </div>`;
            } else if (dayCount > daysInMonth) {
                html += `<div class="px-3.5 py-3 border-b border-r border-[#eef1f8] min-h-[80px] lg:min-h-[100px] flex flex-col items-center sm:items-start transition-all" style="background: #fafbff;">
                    <span class="text-xs font-semibold text-[#cbd2e0] flex items-center justify-center w-7 h-7 rounded-full">${nextMonthDay}</span>
                </div>`;
                nextMonthDay++;
            } else {
                const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(dayCount).padStart(2, '0')}`;
                const isToday = isTodayDate(year, month, dayCount);
                const isSelected = isSelectedDate(year, month, dayCount);
                
                let cellClasses = 'px-3.5 py-3 border-b border-r border-[#eef1f8] min-h-[80px] lg:min-h-[100px] flex flex-col items-center sm:items-start transition-all duration-200 cursor-pointer relative ';
                let cellStyle = 'background: #ffffff;';
                let numberClasses = 'text-xs font-bold flex items-center justify-center w-7 h-7 rounded-full transition-all ';
                
                if (isSelected) {
                    cellStyle = 'background: linear-gradient(135deg, rgba(124, 58, 237, 0.08) 0%, rgba(99, 102, 241, 0.05) 100%); box-shadow: inset 0 0 0 1.5px rgba(124, 58, 237, 0.35);';
                    numberClasses += 'bg-gradient-to-br from-purple-600 to-indigo-500 text-white shadow-md shadow-purple-600/30 ';
                } else if (isToday) {
                    cellStyle = 'background: rgba(124, 58, 237, 0.03);';
                    numberClasses += 'bg-purple-100 text-purple-700 ';
                } else {
                    cellClasses += 'hover:bg-purple-50/50 ';
                    numberClasses += 'text-[#334155] ';
                }

                const todayBadge = isToday
                    ? `<span class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-extrabold uppercase tracking-wider bg-purple-100 text-purple-700">Today</span>`
                    : '';
                
                html += `<div class="${cellClasses}" style="${cellStyle}" data-date="${dateStr}" data-day="${dayCount}" onclick="selectDate('${dateStr}')">
                    <div class="flex flex-col items-center sm:items-start w-full gap-1.5">
                        <div class="flex items-center justify-center sm:justify-between w-full">
                            <span class="${numberClasses}">${dayCount}</span>
                            ${todayBadge}
                        </div>
                        <span class="booking-label hidden lg:block text-[11px] font-semibold text-[#94a3b8] leading-tight text-left w-full truncate"></span>
                        <span class="booking-indicator lg:hidden h-1.5 w-1.5 rounded-full hidden"></span>
                    </div>
                </div>`;
                dayCount++;
            }
        }
        
        document.getElementById('calendar-grid').innerHTML = html;
        loadMonthBookings(year, month);
    }

    function isTodayDate(year, month, day) {
        const today = new Date();
        return today.getFullYear() === year && today.getMonth() === month && today.getDate() === day;
    }

    function isSelectedDate(year, month, day) {
        return selectedDate.getFullYear() === year && selectedDate.getMonth() === month && selectedDate.getDate() === day;
    }

    function loadMonthBookings(year, month) {
        const startDate = `${year}-${String(month + 1).padStart(2, '0')}-01`;
        const lastDay = new Date(year, month + 1, 0).getDate();
        const endDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
        
        fetch(`${bookingsApiUrl}?start_date=${startDate}&end_date=${endDate}`)
            .then(res => res.json())
            .then(data => {
                if (data.dates) {
                    Object.keys(data.dates).forEach(dateStr => {
                        markDateAsBooked(dateStr, data.dates[dateStr]);
                    });
                }
            })
            .catch(err => console.error('Error loading month bookings:', err));
    }

    function markDateAsBooked(dateStr, bookings) {
        const dayEl = document.querySelector(`[data-date="${dateStr}"]`);
        if (!dayEl) return;

        const isSelected = dayEl.dataset.date === formatDateStr(selectedDate);
        const numberEl = dayEl.querySelector('div > div > span:first-child');
        if (numberEl && !isSelected) {
            numberEl.classList.remove('text-[#334155]', 'bg-purple-100', 'text-purple-700');
            numberEl.classList.add('bg-gradient-to-br', 'from-emerald-500', 'to-emerald-600', 'text-white', 'shadow-md', 'shadow-emerald-500/30');
        }

        const labelEl = dayEl.querySelector('.booking-label');
        if (labelEl && bookings && bookings.length > 0) {
            const extraCount = bookings.length > 1 ? ` (+${bookings.length - 1})` : '';
            labelEl.textContent = bookings[0].room_name + extraCount;
            labelEl.classList.remove('text-[#94a3b8]');
            labelEl.classList.add('text-emerald-600');
        }

        const indicator = dayEl.querySelector('.booking-indicator');
        if (indicator) {
            indicator.classList.remove('hidden');
            indicator.classList.add('bg-emerald-500');
        }
    }

    window.selectDate = function(dateStr) {
        selectedDate = new Date(dateStr + 'T00:00:00');
        renderCalendar();
        loadBookingsForDate(dateStr);
    };

    function loadBookingsForDate(dateStr) {
        const dateObj = new Date(dateStr + 'T00:00:00');
        const day = dateObj.getDate();
        const month = monthNames[dateObj.getMonth()];
        const year = dateObj.getFullYear();
        const formattedLabel = `${day} ${month} ${year}`;
        
        document.getElementById('selected-date-title').textContent = `Bookings on ${formattedLabel}`;
        document.getElementById('bookings-list').innerHTML = `
            <div class="modern-card p-8 text-center">
                <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-purple-500 mx-auto"></div>
            </div>`;
        
        fetch(`${bookingsApiUrl}?date=${dateStr}`)
            .then(res => res.json())
            .then(data => {
                renderBookingsList(data.bookings);
                renderAvailableRooms(data.available_rooms, formattedLabel, data.is_past);
            })
            .catch(err => {
                console.error('Error loading date details:', err);
                renderBookingsList([]);
                renderAvailableRooms([], formattedLabel, false);
            });
    }

    function renderBookingsList(bookings) {
        const container = document.getElementById('bookings-list');
        if (!bookings || bookings.length === 0) {
            container.innerHTML = `
                <div class="modern-card p-8 text-center">
                    <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fafbff] border border-[#eef1f8] mb-3">
                        <svg class="h-6 w-6 text-[#94a3b8]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-[#334155] text-sm font-bold">No bookings found</p>
                    <p class="text-[#94a3b8] text-xs mt-1 font-medium">All rooms are available on this date.</p>
                </div>`;
            return;
        }
        
        let html = '';
        bookings.forEach(booking => {
            const badge = booking.status === 'approved'
                ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200"><span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>Approved</span>'
                : '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200"><span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>Pending</span>';
            
            html += `
                <div class="modern-card p-5 group">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-start gap-2 min-w-0">
                            <div class="icon-container h-8 w-8 flex-shrink-0" style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(99, 102, 241, 0.08));">
                                <svg class="h-3.5 w-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#0f1419] truncate">${escapeHtml(booking.room_name)}</p>
                                ${booking.room_building ? `<p class="text-xs text-[#94a3b8] truncate font-medium">${escapeHtml(booking.room_building)}</p>` : ''}
                            </div>
                        </div>
                        ${badge}
                    </div>
                    
                    <div class="flex items-center gap-2 mb-3 text-[#334155] text-sm bg-[#fafbff] rounded-lg px-3 py-2 border border-[#eef1f8]">
                        <svg class="h-4 w-4 text-purple-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="font-bold text-xs">${escapeHtml(booking.start_time)} – ${escapeHtml(booking.end_time)}</span>
                    </div>
                    
                    ${booking.purpose ? `<div class="mb-3"><p class="text-[10px] uppercase tracking-widest text-[#94a3b8] font-bold mb-1">Purpose</p><p class="text-sm font-semibold text-[#334155]">${escapeHtml(booking.purpose)}</p></div>` : ''}
                    
                    <div class="flex items-center gap-1.5 text-[#94a3b8] text-xs pt-3 border-t border-[#eef1f8]">
                        <svg class="h-3.5 w-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span class="font-medium">Booked by: <span class="text-[#334155] font-bold">${escapeHtml(booking.user_name)}</span></span>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    function renderAvailableRooms(rooms, formattedLabel, isPast) {
        const wrapper = document.getElementById('available-rooms-wrapper');
        const heading = document.getElementById('available-rooms-heading');
        const grid = document.getElementById('available-rooms-grid');
        const edgeText = document.getElementById('edge-scroll-text');

        if (isPast || !rooms || rooms.length === 0) {
            hasAvailableRoomsBelow = false;
            wrapper.classList.add('hidden');
            grid.innerHTML = '';
            updateEdgeCueVisibility();
            return;
        }

        hasAvailableRoomsBelow = true;
        wrapper.classList.remove('hidden');
        heading.textContent = `Available Rooms on ${formattedLabel}`;

        if (edgeText) {
            edgeText.textContent = `Available Rooms (${rooms.length})`;
        }

        grid.innerHTML = rooms.map(room => {
            const hasPartialBookings = room.booked_slots && room.booked_slots.length > 0;
            const statusBadge = hasPartialBookings
                ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-amber-700 whitespace-nowrap">
                       <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Partially Booked
                   </span>`
                : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-700 whitespace-nowrap">
                       <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Available
                   </span>`;

            const bookedSlotsNotice = hasPartialBookings
                ? `<div class="mb-4 px-3 py-2 rounded-xl bg-amber-50/70 border border-amber-200/80 text-[11px] text-amber-800">
                       <span class="font-bold">Booked slots:</span> ${escapeHtml(room.booked_slots.join(', '))}
                   </div>`
                : '';

            return `
                <div class="modern-card p-6 flex flex-col justify-between hover:shadow-lg transition-all duration-200">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="icon-container h-11 w-11 flex-shrink-0" style="background: linear-gradient(135deg, rgba(124, 58, 237, 0.15), rgba(99, 102, 241, 0.08));">
                                    <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base font-extrabold text-[#0f1419] truncate">${escapeHtml(room.name)}</h3>
                                    <p class="text-xs text-[#94a3b8] font-medium truncate">${escapeHtml(room.building)}</p>
                                </div>
                            </div>
                            ${statusBadge}
                        </div>

                        <div class="mb-3">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#fafbff] border border-[#eef1f8] text-xs font-bold text-[#475569]">
                                <svg class="h-3.5 w-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                ${room.capacity} seats
                            </span>
                        </div>

                        <p class="text-xs text-[#64748b] line-clamp-2 mb-4 leading-relaxed">
                            ${escapeHtml(room.description)}
                        </p>

                        ${bookedSlotsNotice}
                    </div>

                    <div class="flex items-center gap-2.5 pt-4 border-t border-[#eef1f8]">
                        <a href="${room.book_url}" class="btn-modern btn-primary flex-1 justify-center text-xs py-2.5">
                            Book Now
                        </a>
                        <a href="${room.show_url}" class="btn-modern btn-secondary text-xs py-2.5 px-4">
                            Details
                        </a>
                    </div>
                </div>
            `;
        }).join('');

        setTimeout(updateEdgeCueVisibility, 60);
    }

    document.getElementById('prev-month').addEventListener('click', () => { currentDate.setMonth(currentDate.getMonth() - 1); renderCalendar(); });
    document.getElementById('next-month').addEventListener('click', () => { currentDate.setMonth(currentDate.getMonth() + 1); renderCalendar(); });
    document.getElementById('today-btn').addEventListener('click', () => {
        currentDate = new Date();
        const todayStr = formatDateStr(currentDate);
        selectDate(todayStr);
    });

    renderCalendar();
    selectDate(formatDateStr(new Date()));
});
</script>
@endpush