<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Display the calendar view.
     */
    public function index(): View
    {
        $user = Auth::user();
        
        if ($user->isSuper()) {
            $rooms = Room::where('is_active', true)->orderBy('name')->get();
        } elseif ($user->isAdmin()) {
            $assignedRoomIds = $user->assigned_rooms ?? [];
            $rooms = Room::whereIn('id', $assignedRoomIds)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        } else {
            $rooms = Room::where('is_active', true)->orderBy('name')->get();
        }

        return view('calendar.index', compact('rooms'));
    }

    /**
     * Get bookings for a specific date or date range (API) + available rooms (7 AM - 6 PM).
     */
    public function getBookings(Request $request)
    {
        $user = Auth::user();
        
        // Range mode — untuk tanda tarikh bertempah pada kalendar bulanan
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $request->validate([
                'start_date' => ['required', 'date'],
                'end_date'   => ['required', 'date', 'after_or_equal:start_date'],
            ]);
            
            $query = Booking::with(['user', 'room'])
                ->whereBetween('start_time', [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ])
                ->whereIn('status', ['approved', 'pending']);
            
            if ($user->isAdmin() && !$user->isSuper()) {
                $assignedRoomIds = $user->assigned_rooms ?? [];
                $query->whereIn('room_id', $assignedRoomIds);
            }
            
            $bookings = $query->get();
            
            $groupedByDate = [];
            foreach ($bookings as $booking) {
                if (!$booking->room) continue;
                $dateKey = $booking->start_time->format('Y-m-d');
                if (!isset($groupedByDate[$dateKey])) {
                    $groupedByDate[$dateKey] = [];
                }
                $groupedByDate[$dateKey][] = [
                    'id'        => $booking->id,
                    'room_name' => $booking->room->name,
                    'status'    => $booking->status,
                ];
            }
            
            return response()->json([
                'dates' => $groupedByDate,
            ]);
        }
        
        // Single date mode — senarai tempahan kanan + bilik available di bawah (7 AM - 6 PM)
        $request->validate([
            'date' => ['required', 'date'],
        ]);
        
        $date = $request->date;
        
        $query = Booking::with(['user', 'room'])
            ->whereDate('start_time', $date)
            ->whereIn('status', ['approved', 'pending'])
            ->orderBy('start_time');
        
        if ($user->isAdmin() && !$user->isSuper()) {
            $assignedRoomIds = $user->assigned_rooms ?? [];
            $query->whereIn('room_id', $assignedRoomIds);
        }
        
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }
        
        $rawBookings = $query->get();

        $bookings = $rawBookings->map(function ($booking) {
            return [
                'id'            => $booking->id,
                'date'          => $booking->start_time->format('Y-m-d'),
                'room_name'     => $booking->room->name ?? 'Unknown Room',
                'room_building' => $booking->room->building ?? '',
                'user_name'     => $booking->user->name ?? 'Unknown User',
                'start_time'    => $booking->start_time->format('g:i A'),
                'end_time'      => $booking->end_time->format('g:i A'),
                'purpose'       => $booking->purpose,
                'status'        => $booking->status,
            ];
        });

        // Kira bilik yang masih available antara 7:00 AM hingga 6:00 PM
        $isPastDate = Carbon::parse($date)->lt(Carbon::today());
        $availableRooms = [];

        if (!$isPastDate) {
            $dayStart = Carbon::parse($date . ' 07:00:00');
            $dayEnd   = Carbon::parse($date . ' 18:00:00');

            // Ambil semua tempahan pada tarikh ini untuk semua bilik aktif
            $allDayBookings = Booking::whereDate('start_time', $date)
                ->whereIn('status', ['approved', 'pending'])
                ->orderBy('start_time')
                ->get()
                ->groupBy('room_id');

            $activeRooms = Room::where('is_active', true)->orderBy('name')->get();

            foreach ($activeRooms as $room) {
                $roomBookings = $allDayBookings->get($room->id, collect());

                // Gabungkan selang masa yang bertindih dalam waktu 7 AM - 6 PM
                $intervals = [];
                $bookedSlots = [];

                foreach ($roomBookings as $b) {
                    $bookedSlots[] = $b->start_time->format('g:i A') . ' - ' . $b->end_time->format('g:i A');

                    $s = $b->start_time->lt($dayStart) ? $dayStart->copy() : $b->start_time->copy();
                    $e = $b->end_time->gt($dayEnd) ? $dayEnd->copy() : $b->end_time->copy();

                    if ($e->gt($s)) {
                        $intervals[] = [$s->timestamp, $e->timestamp];
                    }
                }

                // Kira jumlah minit yang telah ditempah antara 7:00 AM - 6:00 PM (660 minit)
                $bookedMinutes = 0;
                if (!empty($intervals)) {
                    usort($intervals, fn($a, $b) => $a[0] <=> $b[0]);
                    $merged = [$intervals[0]];

                    for ($i = 1; $i < count($intervals); $i++) {
                        $lastIdx = count($merged) - 1;
                        if ($intervals[$i][0] <= $merged[$lastIdx][1]) {
                            $merged[$lastIdx][1] = max($merged[$lastIdx][1], $intervals[$i][1]);
                        } else {
                            $merged[] = $intervals[$i];
                        }
                    }

                    foreach ($merged as $m) {
                        $bookedMinutes += ($m[1] - $m[0]) / 60;
                    }
                }

                // Jika ditempah penuh 7 AM - 6 PM (>= 660 minit), sembunyikan bilik ini
                if ($bookedMinutes >= 660) {
                    continue;
                }

                $availableRooms[] = [
                    'id'           => $room->id,
                    'name'         => $room->name,
                    'building'     => $room->building ?? 'Kompleks Pengurusan',
                    'capacity'     => $room->capacity,
                    'description'  => $room->description ?? 'Suitable for meetings and events.',
                    'show_url'     => route('rooms.show', $room->id),
                    'book_url'     => route('bookings.create', ['room_id' => $room->id, 'date' => $date]),
                    'booked_slots' => $bookedSlots,
                ];
            }
        }
        
        return response()->json([
            'date'            => $date,
            'is_past'         => $isPastDate,
            'bookings'        => $bookings,
            'count'           => $bookings->count(),
            'available_rooms' => $availableRooms,
        ]);
    }
}