<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CateringPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    /**
     * Welcome Page
     */
    public function welcome($name)
    {
        return view('welcome', compact('name'));
    }

    /**
     * Show Booking Form
     */
    public function create()
    {
        $packages = CateringPackage::all();

        return view('booking.create', compact('packages'));
    }

    /**
     * Store Booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'venue' => 'required|string|max:255',
            'catering_package_id' => 'required|exists:catering_packages,id',
            'payment_receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Prevent double booking
        $existingBooking = Booking::where('event_date', $request->event_date)
            ->where('catering_package_id', $request->catering_package_id)
            ->exists();

        if ($existingBooking) {
            return back()
                ->withInput()
                ->with('error', 'This catering package is already booked on the selected date.');
        }

        $receipt = null;

        if ($request->hasFile('payment_receipt')) {

            $receipt = $request->file('payment_receipt')->store(
                'receipts',
                'public'
            );

        }

        Booking::create([

            'user_id' => Auth::id(),

            'customer_name' => $request->customer_name,

            'event_date' => $request->event_date,

            'venue' => $request->venue,

            'catering_package_id' => $request->catering_package_id,

            'payment_receipt' => $receipt,

            'status' => 'Pending',

        ]);

        return redirect()
            ->route('booking.create')
            ->with('success', 'Booking submitted successfully.');
    }

    /**
     * Admin - View All Bookings
     */
    public function index()
    {
        $bookings = Booking::with(['user', 'cateringPackage'])
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Confirm Booking
     */
    public function approve(Booking $booking)
    {
        $booking->update([
            'status' => 'Confirmed',
        ]);

        return back()->with('success', 'Booking confirmed successfully.');
    }

    /**
     * Cancel Booking
     */
    public function cancel(Booking $booking)
    {
        $booking->update([
            'status' => 'Cancelled',
        ]);

        return back()->with('success', 'Booking cancelled successfully.');
    }

    /**
     * Delete Booking
     */
    public function destroy(Booking $booking)
    {
        if ($booking->payment_receipt) {

            Storage::disk('public')->delete($booking->payment_receipt);

        }

        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }

    /**
     * User - My Bookings
     */
    public function myBookings()
    {
        $bookings = Booking::with('cateringPackage')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.bookings.index', compact('bookings'));
    }

    /**
 * Calendar Events
 */
public function calendarEvents(Request $request)
{
    $query = Booking::with('cateringPackage');

    if ($request->filled('package')) {
        $query->where('catering_package_id', $request->package);
    }

    $bookings = $query->get();

    $events = [];

    foreach ($bookings as $booking) {

        $color = match($booking->status){
            'Confirmed' => '#22c55e',
            'Pending'   => '#f59e0b',
            'Cancelled' => '#ef4444',
            default     => '#3b82f6'
        };

        $events[] = [
            'title' => $booking->cateringPackage->package_name,
            'start' => $booking->event_date,
            'color' => $color,
            'extendedProps' => [
                'customer' => $booking->customer_name,
                'venue' => $booking->venue,
                'status' => $booking->status,
            ]
        ];
    }

    return response()->json($events);
}
}