<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Rating;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\SettingsService;

class AppointmentController extends Controller
{
    /**
     * Resolve the current customer's salon_id defensively.
     */
    private function resolveSalonId(): ?int
    {
        $user = auth()->user();
        if (!$user) {
            return app('current_salon')?->id;
        }
        return $user->customer?->salon_id
            ?? $user->salon_id
            ?? app('current_salon')?->id;
    }

    /**
     * Get or link/create the Customer model associated with the authenticated user.
     */
    private function resolveCustomer(): ?\App\Models\Customer
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }

        if ($user->customer) {
            return $user->customer;
        }

        $salonId = $this->resolveSalonId();
        if (!$salonId) {
            return null;
        }

        // Try to find customer by user_id or email within the user's salon
        $customer = \App\Models\Customer::where('salon_id', $salonId)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
                if (!empty($user->phone)) {
                    $q->orWhere('phone', $user->phone);
                }
            })->first();

        if ($customer) {
            if (!$customer->user_id) {
                $customer->update(['user_id' => $user->id]);
            }
            return $customer;
        }

        // Auto-create a linked Customer record for the authenticated customer user
        try {
            $nameParts = explode(' ', trim($user->name ?? ''), 2);
            $firstName = !empty($nameParts[0]) ? $nameParts[0] : 'Customer';
            $lastName = $nameParts[1] ?? '';

            $customer = \App\Models\Customer::create([
                'salon_id' => $salonId,
                'user_id' => $user->id,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'name' => $user->name ?? 'Customer',
                'email' => $user->email,
                'phone' => !empty($user->phone) ? $user->phone : '0000000000',
                'status' => 'active',
                'preferred_contact' => 'email',
            ]);

            return $customer;
        } catch (\Exception $e) {
            \Log::warning('Could not auto-create customer for user ' . $user->id . ': ' . $e->getMessage());
            return null;
        }
    }

    public function dashboard(Request $request)
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return redirect()->route('login')
                    ->with('error', 'Customer profile could not be located. Please log in again.');
            }

            $salonId = $this->resolveSalonId();
            $salon = $customer->salon ?? \App\Models\Salon::find($salonId);
            $isOnTrial = $salon && method_exists($salon, 'isOnTrial') && $salon->isOnTrial();
            $hasLoyalty = \App\Helpers\ModuleHelper::loyaltyEnabled() && $salon && ($salon->hasLoyaltyProgram() || $isOnTrial);
            $hasFeedback = \App\Helpers\ModuleHelper::feedbackEnabled() && $salon && ($salon->hasFeedbackModule() || $isOnTrial);

            $loyaltyPoints = (int)($customer->loyalty_points ?? 0);
            $loyaltySettings = $salon ? app(\App\Services\LoyaltyService::class)->getSettings($salon) : [];
            $pointRate = (float)($loyaltySettings['redemption_rate'] ?? 0.05);
            $loyaltyValue = round($loyaltyPoints * $pointRate, 2);
            $minPointsToRedeem = (int)($loyaltySettings['min_points_to_redeem'] ?? 50);
            $loyaltyExpiryMonths = (int)($loyaltySettings['points_expiry_months'] ?? 12);

            // Get appointment statistics
            $stats = [
                'total' => $customer->bookings()->count(),
                'upcoming' => $customer->bookings()->upcoming()->count(),
                'completed' => $customer->bookings()->where('status', 'completed')->count(),
                'cancelled' => $customer->bookings()->cancelled()->count(),
                'pending' => $customer->bookings()->where('status', 'pending')->count(),
            ];

            // Upcoming appointments
            $upcomingAppointments = $customer->bookings()
                ->with(['service', 'staff', 'package'])
                ->upcoming()
                ->orderBy('start_time', 'asc')
                ->take(5)
                ->get();

            // Completed appointments (for review / rating and recent history)
            $completedAppointments = $customer->bookings()
                ->with(['service', 'staff', 'package'])
                ->where('status', 'completed')
                ->latest('start_time')
                ->take(10)
                ->get();

            // Services for Quick Book
            $services = Service::where('salon_id', $salonId)->where('status', 'active')->get();

            // Check for completed unrated appointment to trigger popup modal (completed within last 14 days)
            $pendingFeedbackBooking = null;
            if ($hasFeedback) {
                $pendingFeedbackBooking = $customer->bookings()
                    ->with(['service', 'staff'])
                    ->where('status', 'completed')
                    ->where('is_rated', false)
                    ->whereNull('rating')
                    ->where('start_time', '>=', now()->subDays(14))
                    ->latest('start_time')
                    ->first();
            }

            // Loyalty transactions (recent 5 on dashboard)
            $loyaltyTransactions = collect();
            if ($hasLoyalty && class_exists(\App\Models\LoyaltyTransaction::class)) {
                $loyaltyTransactions = \App\Models\LoyaltyTransaction::where('customer_id', $customer->id)
                    ->latest()
                    ->take(5)
                    ->get();
            }

            $salonSlug = request()->route('salon_slug') ?? optional($salon)->slug ?? optional(auth()->user()->salon)->slug ?? 'default';

            return view('customer.dashboard', compact(
                'customer',
                'salon',
                'salonSlug',
                'stats',
                'upcomingAppointments',
                'completedAppointments',
                'services',
                'hasLoyalty',
                'hasFeedback',
                'loyaltyPoints',
                'loyaltyValue',
                'minPointsToRedeem',
                'loyaltyExpiryMonths',
                'pendingFeedbackBooking',
                'loyaltyTransactions'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading customer dashboard: ' . $e->getMessage());
            return redirect()->route('customer.appointments.index', ['salon_slug' => request()->route('salon_slug') ?? 'default']);
        }
    }

    /**
     * Display customer loyalty points & full transaction history log.
     */
    public function points(Request $request)
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return redirect()->route('login')
                    ->with('error', 'Customer profile could not be located. Please log in again.');
            }

            $salonId = $this->resolveSalonId();
            $salon = $customer->salon ?? \App\Models\Salon::find($salonId);
            $isOnTrial = $salon && method_exists($salon, 'isOnTrial') && $salon->isOnTrial();
            $hasLoyalty = \App\Helpers\ModuleHelper::loyaltyEnabled() && $salon && ($salon->hasLoyaltyProgram() || $isOnTrial);

            $loyaltyPoints = (int)($customer->loyalty_points ?? 0);
            $loyaltySettings = $salon ? app(\App\Services\LoyaltyService::class)->getSettings($salon) : [];
            $pointRate = (float)($loyaltySettings['redemption_rate'] ?? 0.05);
            $loyaltyValue = round($loyaltyPoints * $pointRate, 2);
            $minPointsToRedeem = (int)($loyaltySettings['min_points_to_redeem'] ?? 50);
            $pointsPerCurrency = (int)($loyaltySettings['points_per_currency'] ?? 1);
            $maxDiscountPct = (int)($loyaltySettings['max_discount_percentage'] ?? 50);

            // Fetch paginated transactions strictly scoped to this authenticated customer and salon (IDOR-safe)
            $transactionsQuery = \App\Models\LoyaltyTransaction::where('customer_id', $customer->id)
                ->where('salon_id', $salonId)
                ->with(['booking.service', 'posSale'])
                ->orderBy('id', 'desc');

            if ($request->filled('type') && in_array($request->type, ['earned', 'redeemed', 'adjusted', 'expired'])) {
                $transactionsQuery->where('type', $request->type);
            }

            $transactions = $transactionsQuery->paginate(15)->withQueryString();

            // Lifetime summaries
            $totalEarned = (int)\App\Models\LoyaltyTransaction::where('customer_id', $customer->id)
                ->where('salon_id', $salonId)
                ->where('points', '>', 0)
                ->sum('points');

            $totalRedeemed = (int)abs(\App\Models\LoyaltyTransaction::where('customer_id', $customer->id)
                ->where('salon_id', $salonId)
                ->where('points', '<', 0)
                ->sum('points'));

            // Tier calculation based on lifetime points
            $tier = 'Bronze';
            $tierBadge = 'bg-secondary';
            $nextTierPoints = 500;
            if ($totalEarned >= 2500) {
                $tier = 'VIP Platinum';
                $tierBadge = 'bg-dark text-warning border border-warning';
                $nextTierPoints = null;
            } elseif ($totalEarned >= 1000) {
                $tier = 'Gold Member';
                $tierBadge = 'bg-warning text-dark';
                $nextTierPoints = 2500;
            } elseif ($totalEarned >= 500) {
                $tier = 'Silver Member';
                $tierBadge = 'bg-info text-white';
                $nextTierPoints = 1000;
            }

            $salonSlug = request()->route('salon_slug') ?? optional($salon)->slug ?? 'default';

            return view('customer.loyalty.index', compact(
                'customer',
                'salon',
                'hasLoyalty',
                'loyaltyPoints',
                'loyaltyValue',
                'pointRate',
                'minPointsToRedeem',
                'pointsPerCurrency',
                'maxDiscountPct',
                'transactions',
                'totalEarned',
                'totalRedeemed',
                'tier',
                'tierBadge',
                'nextTierPoints',
                'salonSlug'
            ));
        } catch (\Exception $e) {
            \Log::error('Error loading customer points log: ' . $e->getMessage());
            return redirect()->route('customer.dashboard', ['salon_slug' => request()->route('salon_slug') ?? 'default'])
                ->with('error', 'Could not load points log at this time.');
        }
    }

    public function index(Request $request)
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return redirect()->route('login')
                    ->with('error', 'Customer profile could not be located. Please log in again.');
            }

            // Get appointment statistics
            $stats = [
                'total' => $customer->bookings()->count(),
                'upcoming' => $customer->bookings()->upcoming()->count(),
                'completed' => $customer->bookings()->completed()->count(),
                'cancelled' => $customer->bookings()->cancelled()->count(),
            ];

            // Get filtered appointments for the list
            $status = $request->get('status', 'upcoming');
            $query = $customer->bookings()->with(['service', 'staff']);

            switch ($status) {
                case 'upcoming':
                    $query->upcoming();
                    break;
                case 'completed':
                    $query->completed();
                    break;
                case 'cancelled':
                    $query->cancelled();
                    break;
            }

            $appointments = $query->latest()->paginate(10);

            // Loyalty points & customer balance
            $salon = $customer->salon ?? \App\Models\Salon::find($this->resolveSalonId());
            $isOnTrial = $salon && method_exists($salon, 'isOnTrial') && $salon->isOnTrial();
            $hasLoyalty = \App\Helpers\ModuleHelper::loyaltyEnabled() && $salon && ($salon->hasLoyaltyProgram() || $isOnTrial);
            $hasFeedback = \App\Helpers\ModuleHelper::feedbackEnabled() && $salon && ($salon->hasFeedbackModule() || $isOnTrial);

            $loyaltyPoints = (int)($customer->loyalty_points ?? 0);
            $loyaltySettings = $salon ? app(\App\Services\LoyaltyService::class)->getSettings($salon) : [];
            $pointRate = (float)($loyaltySettings['redemption_rate'] ?? 0.05);
            $loyaltyValue = round($loyaltyPoints * $pointRate, 2);
            $minPointsToRedeem = (int)($loyaltySettings['min_points_to_redeem'] ?? 50);
            $loyaltyExpiryMonths = (int)($loyaltySettings['points_expiry_months'] ?? 12);

            // Check for completed unrated appointment to trigger popup modal (completed within last 14 days)
            $pendingFeedbackBooking = null;
            if ($hasFeedback) {
                $pendingFeedbackBooking = $customer->bookings()
                    ->with(['service', 'staff'])
                    ->where('status', 'completed')
                    ->where('is_rated', false)
                    ->whereNull('rating')
                    ->where('start_time', '>=', now()->subDays(14))
                    ->latest('start_time')
                    ->first();
            }

            $loyaltyTransactions = collect();
            if ($hasLoyalty && class_exists(\App\Models\LoyaltyTransaction::class)) {
                $loyaltyTransactions = \App\Models\LoyaltyTransaction::where('customer_id', $customer->id)
                    ->latest()
                    ->take(15)
                    ->get();
            }

            return view('customer.appointments.index', compact(
                'stats',
                'appointments',
                'status',
                'hasLoyalty',
                'hasFeedback',
                'loyaltyPoints',
                'loyaltyValue',
                'minPointsToRedeem',
                'loyaltyExpiryMonths',
                'pendingFeedbackBooking',
                'loyaltyTransactions'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to load appointments. Please try again.');
        }
    }

    /**
     * API endpoint to fetch appointments for calendar
     */
    public function apiAppointments(Request $request)
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return response()->json(['error' => 'Customer profile incomplete'], 403);
            }

            $bookings = $customer->bookings()
                ->with(['service', 'staff'])
                ->get()
                ->map(function ($booking) {
                    // Color code by status
                    $color = match ($booking->status) {
                        'confirmed' => '#28a745',
                        'pending' => '#ffc107',
                        'completed' => '#17a2b8',
                        'cancelled' => '#dc3545',
                        default => '#6c757d'
                    };

                    return [
                        'id' => $booking->id,
                        'title' => $booking->service ? $booking->service->name : 'Unknown Service',
                        'start' => $booking->start_time->setTimezone(salon_timezone())->toIso8601String(),
                        'end' => $booking->end_time->setTimezone(salon_timezone())->toIso8601String(),
                        'backgroundColor' => $color,
                        'borderColor' => $color,
                        'extendedProps' => [
                            'service' => $booking->service ? $booking->service->name : 'Unknown Service',
                            'staff' => $booking->staff ? $booking->staff->name : 'Unassigned',
                            'status' => $booking->status
                        ]
                    ];
                });

            return response()->json($bookings);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load appointments'], 500);
        }
    }

    /**
     * API endpoint to get single appointment details
     */
    public function apiAppointmentDetails($id)
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return response()->json(['error' => 'Customer profile incomplete'], 403);
            }

            $booking = $customer->bookings()
                ->with(['service', 'staff'])
                ->findOrFail($id);

            return response()->json([
                'id' => $booking->id,
                'service' => $booking->service,
                'staff' => $booking->staff,
                'start_time' => $booking->start_time->setTimezone(salon_timezone())->toIso8601String(),
                'end_time' => $booking->end_time->setTimezone(salon_timezone())->toIso8601String(),
                'status' => $booking->status,
                'amount' => $booking->amount,
                'notes' => $booking->notes
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Appointment not found'], 404);
        }
    }

    /**
     * Get the color for appointment status
     */
    private function getStatusColor($status)
    {
        return match ($status) {
            'pending' => '#ffc107', // yellow
            'confirmed' => '#28a745', // green
            'completed' => '#17a2b8', // blue
            'cancelled' => '#dc3545', // red
            default => '#6c757d' // gray
        };
    }

    public function create()
    {
        $salonId = $this->resolveSalonId();
        if (!$salonId) {
            abort(404, 'Salon context could not be determined.');
        }

        $customer = $this->resolveCustomer();

        // Load services with their categories
        $services = Service::where('salon_id', $salonId)
            ->where('status', 'active')
            ->with('category')
            ->orderBy('name')
            ->get();

        // Load categories that have active services
        $categories = \App\Models\ServiceCategory::where('salon_id', $salonId)
            ->where('status', 'active')
            ->whereHas('services', fn($q) => $q->where('status', 'active'))
            ->orderBy('name')
            ->get();

        // Available staff
        $staffMembers = User::role('employee')
            ->where('salon_id', $salonId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);

        $salonSlug = request()->route('salon_slug') ?? app('current_salon')?->slug ?? 'default';

        $settingsService = app(SettingsService::class);
        $salonTimezone = $settingsService->get('timezone', 'UTC', $salonId);
        $todayInSalonTz = Carbon::now($salonTimezone)->format('Y-m-d');
        $advanceBookingDays = (int) $settingsService->get('advance_booking_days', 30, $salonId);
        $maxDateInSalonTz = Carbon::now($salonTimezone)->addDays($advanceBookingDays)->format('Y-m-d');

        return view('customer.appointments.create', compact(
            'services',
            'categories',
            'staffMembers',
            'customer',
            'salonSlug',
            'salonTimezone',
            'todayInSalonTz',
            'maxDateInSalonTz'
        ));
    }

    /**
     * Calendar view for customer appointments.
     * Fixes BUG-01e: route customer.appointments.calendar had no method.
     * Shows the same appointment list view in calendar layout.
     */
    public function calendar(Request $request)
    {
        return $this->index($request);
    }

    public function store(Request $request)
    {
        // Support ISO start_time input if date/time are not separately supplied
        if ((!$request->has('date') || !$request->has('time')) && $request->has('start_time')) {
            try {
                $parsedTime = Carbon::parse($request->input('start_time'));
                $request->merge([
                    'date' => $parsedTime->format('Y-m-d'),
                    'time' => $parsedTime->format('H:i'),
                ]);
            } catch (\Exception $e) {
                // Ignore parse errors and let validator handle
            }
        }

        // Normalise: service_ids[] array OR single service_id
        $serviceIds = $request->input('service_ids', []);
        if (empty($serviceIds) && $request->filled('service_id')) {
            $serviceIds = [$request->input('service_id')];
        }
        $request->merge(['service_ids' => $serviceIds]);

        $salonId = $this->resolveSalonId();

        $validated = $request->validate([
            'service_ids'   => 'required|array|min:1',
            'service_ids.*' => [
                'required',
                'exists:services,id',
                function ($attribute, $value, $fail) use ($salonId) {
                    $service = Service::find($value);
                    if ($service && $salonId && $service->salon_id !== $salonId) {
                        $fail('One or more selected services are not available.');
                    }
                },
            ],
            'staff_id' => [
                'nullable',
                $salonId
                    ? Rule::exists('users', 'id')->where(fn ($q) => $q->where('salon_id', $salonId))
                    : 'exists:users,id',
            ],
            'date'     => 'required|date|after_or_equal:today',
            'time'     => 'required|date_format:H:i',
            'notes'    => 'nullable|string|max:1000',
        ]);

        // Defensive check for customer record
        $customer = $this->resolveCustomer();
        if (!$customer) {
            return response()->json([
                'message' => 'No customer profile found. Please complete your profile before booking an appointment.'
            ], 422);
        }

        $settingsService = app(SettingsService::class);
        $timezone = $settingsService->get('timezone', 'UTC', $customer->salon_id);

        // Check advance booking limit
        $advanceBookingDays = (int) $settingsService->get('advance_booking_days', 30, $customer->salon_id);
        $bookingDate = Carbon::parse($validated['date'], $timezone)->startOfDay();
        $maxDate = Carbon::now($timezone)->startOfDay()->addDays($advanceBookingDays);
        if ($bookingDate->gt($maxDate)) {
            return response()->json([
                'message' => "Bookings can only be made up to {$advanceBookingDays} days in advance."
            ], 422);
        }

        // Parse start datetime in salon timezone
        $startDateTime = Carbon::createFromFormat('Y-m-d H:i', $validated['date'] . ' ' . $validated['time'], $timezone);

        if ($startDateTime->isPast()) {
            return response()->json([
                'message' => 'Cannot book an appointment in the past.'
            ], 422);
        }

        // Validate staff belongs to salon if provided
        $staffId = null;
        if (!empty($validated['staff_id'])) {
            $staff = User::where('id', $validated['staff_id'])->where('salon_id', $salonId)->first();
            if ($staff) {
                $staffId = $staff->id;
            }
        }

        try {
            DB::beginTransaction();

            // Load all selected services and compute cumulative duration & total amount
            $services = Service::whereIn('id', $validated['service_ids'])
                ->where('salon_id', $salonId)
                ->where('status', 'active')
                ->get();

            if ($services->isEmpty()) {
                return response()->json(['message' => 'None of the selected services are available.'], 422);
            }

            $taxEnabled = (bool) $settingsService->get('tax_enabled_services', false, $customer->salon_id);
            $taxRate    = (float) $settingsService->get('tax_rate', 0, $customer->salon_id);

            // Respect auto_confirm_bookings setting
            $autoConfirm   = (bool) $settingsService->get('auto_confirm_bookings', false, $customer->salon_id);
            $initialStatus = $autoConfirm ? 'confirmed' : 'pending';

            $isGroup = $services->count() > 1;
            $bookingGroupId = $isGroup ? (string) \Illuminate\Support\Str::uuid() : null;
            $createdBookings = [];
            $currentStartTime = $startDateTime->copy();

            foreach ($services as $idx => $svc) {
                $svcDuration = (int) ($svc->duration ?? 30);
                $serviceEndTime = $currentStartTime->copy()->addMinutes($svcDuration);

                $svcAmount = (float) $svc->price;
                if ($taxEnabled) {
                    $svcAmount += $svcAmount * ($taxRate / 100);
                }

                $bNotes = $validated['notes'] ?? null;
                if ($isGroup && $idx > 0) {
                    $bNotes = ($bNotes ? $bNotes . ' · ' : '') . "Sequential service in group (#" . ($idx + 1) . ")";
                }

                $b = Booking::create([
                    'salon_id'                 => $customer->salon_id,
                    'booking_group_id'         => $bookingGroupId,
                    'customer_id'              => $customer->id,
                    'created_by'               => auth()->id(),
                    'service_id'               => $svc->id,
                    'staff_id'                 => $staffId,
                    'start_time'               => $currentStartTime,
                    'end_time'                 => $serviceEndTime,
                    'notes'                    => $bNotes,
                    'amount'                   => round($svcAmount, 2),
                    'status'                   => $initialStatus,
                    'source'                   => 'online',
                    'staff_assignment_status'  => $staffId ? 'assigned' : 'pending',
                    'time_confirmation_status' => $autoConfirm ? 'confirmed' : 'pending',
                ]);

                $createdBookings[] = $b;
                $currentStartTime = $serviceEndTime; // Next service starts when this one finishes
            }

            $booking = $createdBookings[0];

            DB::commit();

            // Send notification to salon admins (email & system) and customer
            try {
                $notificationService = app(\App\Services\NotificationService::class);
                $notificationService->sendBookingConfirmation($booking);
                if ($staffId) {
                    $notificationService->notifyStaffOfNewBooking($booking);
                }
            } catch (\Exception $notifEx) {
                \Illuminate\Support\Facades\Log::warning('Failed to dispatch notifications for online booking', [
                    'booking_id' => $booking->id,
                    'error' => $notifEx->getMessage()
                ]);
            }

            $successMsg = $autoConfirm
                ? 'Appointment booked and confirmed successfully!'
                : 'Appointment request submitted successfully. Our staff will review and confirm your booking time.';

            return response()->json([
                'success' => true,
                'message' => $successMsg,
                'booking' => $booking,
                'redirect' => route('customer.appointments.index', ['salon_slug' => $customer->salon?->slug ?? request()->route('salon_slug') ?? ''])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to book appointment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // updateTime method removed as it was unused and potentially insecure (IDOR risk).


    public function show(Booking $booking)
    {
        // BUG-02 fix: null-safe customer check prevents fatal Error on non-customer users
        $customer = $this->resolveCustomer();
        if (!$customer || $booking->customer_id !== $customer->id) {
            abort(403, 'Unauthorized action.');
        }

        $booking->load(['service', 'staff']);
        if (request()->ajax()) {
            return response()->json(['success' => true, 'appointment' => $booking]);
        }
        return view('customer.appointments.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        // BUG-02 fix: null-safe customer check prevents fatal Error on non-customer users
        $customer = $this->resolveCustomer();
        if (!$customer || $booking->customer_id !== $customer->id) {
            abort(403, 'Unauthorized action.');
        }

        $booking->delete();

        return redirect()->route('customer.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Get available time slots for a service (or cumulative multi-service duration).
     * Accepts: date, service_id, duration (override), staff_id (optional filter).
     */
    public function getAvailableSlots(Request $request)
    {
        $date      = $request->get('date');
        $serviceId = $request->get('service_id');

        if (!$date || !$serviceId) {
            return response()->json(['error' => 'Date and service are required'], 400);
        }

        $salonId = $this->resolveSalonId();
        if (!$salonId) {
            return response()->json(['error' => 'Salon not found'], 404);
        }

        // Query service strictly within the customer's salon context
        $service = Service::where('id', $serviceId)->where('salon_id', $salonId)->first();
        if (!$service) {
            return response()->json(['error' => 'Service not available'], 404);
        }

        // Allow cumulative duration override from multi-service selections
        $durationOverride = (int) $request->get('duration', 0);
        $duration = $durationOverride > 0 ? $durationOverride : (int) $service->duration;

        // Optional: filter by specific staff member
        $requestedStaffId = (int) $request->get('staff_id', 0);

        // Get salon timezone and settings
        $settings = app(\App\Services\SettingsService::class);
        $timezone = $settings->get('timezone', config('app.timezone', 'UTC'), $salonId);
        $workingStart = $settings->get('working_hours_start', '08:00', $salonId);
        $workingEnd = $settings->get('working_hours_end', '20:00', $salonId);
        $slotInterval = (int) $settings->get('slot_duration', 30, $salonId);
        $bufferTime = (int) $settings->get('appointment_buffer_time', 15, $salonId);
        $allowOverlapping = (bool) $settings->get('allow_overlapping_bookings', false, $salonId);

        // Get active staff members; optionally filter by requested staff_id
        $staffQuery = User::role('employee')
            ->where('salon_id', $salonId)
            ->where('status', 'active');
        if (!empty($requestedStaffId)) {
            $staffQuery->where('id', $requestedStaffId);
        }
        $staffMembers = $staffQuery->get();

        if ($staffMembers->isEmpty()) {
            return response()->json(['error' => 'No staff available'], 404);
        }

        // Parse slot boundaries in salon timezone
        $currentSlot = Carbon::parse($date . ' ' . $workingStart, $timezone);
        $endOfDay = Carbon::parse($date . ' ' . $workingEnd, $timezone);
        $dayOfWeek = Carbon::parse($date, $timezone)->dayOfWeek;

        // Get all bookings for the date
        $dayStart = Carbon::parse($date, $timezone)->startOfDay()->setTimezone('UTC');
        $dayEnd = Carbon::parse($date, $timezone)->endOfDay()->setTimezone('UTC');

        $bookings = Booking::where('salon_id', $salonId)
            ->whereBetween('start_time', [$dayStart, $dayEnd])
            ->where('status', '!=', 'cancelled')
            ->get()
            ->groupBy('staff_id');

        // Get staff schedules for this day
        $staffSchedules = \App\Models\StaffSchedule::whereIn('staff_id', $staffMembers->pluck('id'))
            ->where('day_of_week', $dayOfWeek)
            ->get()
            ->keyBy('staff_id');

        // Get staff absences for this date
        $dateCarbon = Carbon::parse($date, $timezone);
        $staffAbsences = \App\Models\StaffAbsence::whereIn('staff_id', $staffMembers->pluck('id'))
            ->whereDate('start_at', '<=', $dateCarbon)
            ->whereDate('end_at', '>=', $dateCarbon)
            ->pluck('staff_id')
            ->toArray();

        $slots = [];

        // Generate slots
        while ($currentSlot->lt($endOfDay)) {
            // Stop if the slot + duration exceeds end of day
            if ($currentSlot->copy()->addMinutes((int) $duration)->gt($endOfDay)) {
                break;
            }

            $time = $currentSlot->format('H:i');
            $slotStart = $currentSlot->copy();
            $slotEnd = $slotStart->copy()->addMinutes((int) $duration);

            // Check if at least one staff member is available
            $isAvailable = false;

            foreach ($staffMembers as $staff) {
                // Skip if staff is absent
                if (in_array($staff->id, $staffAbsences)) {
                    continue;
                }

                // Check staff schedule
                $schedule = $staffSchedules->get($staff->id);
                if (!$schedule || !$schedule->is_working) {
                    continue;
                }

                // Check if slot is within staff working hours (intersection with salon hours)
                $staffStart = Carbon::createFromFormat('H:i:s', $schedule->start_time, $timezone)->setDateFrom($slotStart);
                $staffEnd = Carbon::createFromFormat('H:i:s', $schedule->end_time, $timezone)->setDateFrom($slotStart);

                // Use intersection: slot must be within both salon hours and staff hours
                $effectiveStart = $slotStart->lt($staffStart) ? $staffStart : $slotStart;
                $effectiveEnd = $slotEnd->gt($staffEnd) ? $staffEnd : $slotEnd;

                // If slot doesn't fit within staff hours, skip
                if ($slotStart->lt($staffStart) || $slotEnd->gt($staffEnd)) {
                    continue;
                }

                // Check for booking conflicts for this staff
                $hasConflict = false;
                if (!$allowOverlapping) {
                    $staffBookings = $bookings->get($staff->id, collect());

                    foreach ($staffBookings as $booking) {
                        $bookingStart = $booking->start_time->copy()->setTimezone($timezone);
                        $bookingEnd = $booking->end_time->copy()->setTimezone($timezone)->addMinutes($bufferTime);

                        // Check overlap
                        if ($slotStart->lt($bookingEnd) && $slotEnd->gt($bookingStart)) {
                            $hasConflict = true;
                            break;
                        }
                    }
                }

                // If this staff is available, mark slot as available
                if (!$hasConflict) {
                    $isAvailable = true;
                    break; // At least one staff is available, no need to check others
                }
            }

            $slots[] = [
                'time' => $time,
                'available' => $isAvailable
            ];

            $currentSlot->addMinutes($slotInterval);
        }

        return response()->json($slots);
    }

    public function getServices()
    {
        $salonId = $this->resolveSalonId();
        if (!$salonId) {
            return response()->json([]);
        }
        $services = Service::where('salon_id', $salonId)
            ->where('status', 'active')
            ->availableForOnlineBooking()
            ->orderBy('name')
            ->get(['id', 'name', 'duration']);

        return response()->json($services);
    }

    public function getStaff()
    {
        $salonId = $this->resolveSalonId();
        if (!$salonId) {
            return response()->json([]);
        }
        $staff = User::role('employee')
            ->where('salon_id', $salonId)
            ->where('status', 'active')
            ->select('id', 'name', 'email')
            ->get();
        return response()->json($staff);
    }

    /**
     * Get the customer's favorite services
     */
    public function getFavoriteServices()
    {
        try {
            $customer = $this->resolveCustomer();
            if (!$customer) {
                return response()->json([
                    'status' => 'success',
                    'favorites' => []
                ]);
            }
            $favorites = $customer->favoriteServices()
                ->with(['category', 'staff'])
                ->get();

            return response()->json([
                'status' => 'success',
                'favorites' => $favorites
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching favorite services', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch favorite services'
            ], 500);
        }
    }

    /**
     * Reschedule an appointment
     */
    public function reschedule(Request $request, Booking $booking)
    {
        // BUG-02 fix: null-safe customer check prevents fatal Error on non-customer users
        $customer = $this->resolveCustomer();
        if (!$customer || $booking->customer_id !== $customer->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check status
        if (in_array($booking->status, ['completed', 'cancelled'])) {
            return response()->json(['message' => 'Cannot reschedule completed or cancelled appointments'], 422);
        }

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
        ]);

        // Check if the combined date and time is in the past
        $timezone = app(SettingsService::class)->get('timezone', 'UTC', $booking->salon_id);

        // Apply advance-booking limit — mirrors the creation flow
        $advanceBookingDays = (int) app(SettingsService::class)->get('advance_booking_days', 30, $booking->salon_id);
        $bookingDate = \Carbon\Carbon::parse($validated['date'], $timezone)->startOfDay();
        $maxDate = \Carbon\Carbon::now($timezone)->startOfDay()->addDays($advanceBookingDays);
        if ($bookingDate->gt($maxDate)) {
            return response()->json([
                'message' => "Appointments can only be rescheduled up to {$advanceBookingDays} days in advance."
            ], 422);
        }

        // Parse date and time in the salon's timezone to avoid conversion issues
        $startDateTime = Carbon::createFromFormat('Y-m-d H:i', $validated['date'] . ' ' . $validated['time'], $timezone);

        if ($startDateTime->isPast()) {
            return response()->json([
                'message' => 'Cannot reschedule to a time in the past.'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $service = $booking->service;

            // Store directly in salon's timezone (no conversion to UTC)
            $startTime = $startDateTime;
            $endTime = $startTime->copy()->addMinutes((int) $service->duration);

            // Update booking
            // We reset status to pending because the new time needs confirmation
            $booking->update([
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => 'pending',
                'staff_assignment_status' => 'pending',
                'time_confirmation_status' => 'pending'
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Appointment rescheduled successfully.',
                'booking' => $booking
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Appointment reschedule failed', ['error' => $e->getMessage(), 'user_id' => auth()->id()]);
            return response()->json([
                'message' => 'Failed to reschedule appointment. Please try again.'
            ], 500);
        }
    }

    /**
     * Rate a completed appointment
     */
    public function rate(Request $request, Booking $booking)
    {
        // Validate the request
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        try {
            // Check if user has a customer profile
            $customer = $this->resolveCustomer();

            // Debug logging
            \Log::info('Rating submission attempt', [
                'user_id' => auth()->id(),
                'customer' => $customer ? $customer->id : 'null',
                'appointment_customer_id' => $booking->customer_id,
                'appointment_id' => $booking->id
            ]);

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer profile not found.'
                ], 403);
            }

            // Check if the booking belongs to the authenticated customer
            if ($booking->customer_id !== $customer->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }

            // Check if the booking is completed
            if ($booking->status !== 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only rate completed appointments.'
                ], 422);
            }

            // Check if already rated
            if ($booking->is_rated) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already rated this appointment.'
                ], 422);
            }

            // Start database transaction
            DB::beginTransaction();

            // Create the rating
            $rating = new Rating([
                'salon_id' => $booking->salon_id,
                'booking_id' => $booking->id,
                'customer_id' => $customer->id, // Use Customer record ID, not auth User ID
                'service_id' => $booking->service_id,
                'employee_id' => $booking->staff_id ?: null,
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]);

            $rating->save();
            $booking->update([
                'is_rated' => true,
                'rating' => (int) $validated['rating'],
            ]);

            // Notify staff and salon admins of the new rating
            try {
                $recipients = collect();
                if ($booking->staff) {
                    $recipients->push($booking->staff);
                }
                $existingRoles = \Spatie\Permission\Models\Role::whereIn('name', ['salon_admin', 'manager'])->pluck('id');
                $admins = \App\Models\User::where('salon_id', $booking->salon_id)
                    ->whereHas('roles', fn($q) => $q->whereIn('roles.id', $existingRoles))
                    ->get();
                if ($booking->salon && $booking->salon->owner) {
                    $admins->push($booking->salon->owner);
                }
                $recipients = $recipients->merge($admins)->filter()->unique('id');
                if ($recipients->isNotEmpty()) {
                    \Illuminate\Support\Facades\Notification::send(
                        $recipients,
                        new \App\Notifications\RatingReceivedNotification($rating, $booking)
                    );
                }
            } catch (\Exception $notifEx) {
                \Log::warning('Rating notification dispatch failed: ' . $notifEx->getMessage(), ['booking_id' => $booking->id]);
            }

            // Commit the transaction
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your rating!'
            ]);

        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            \Log::error('Error submitting rating', [
                'error' => $e->getMessage(),
                'booking_id' => $booking->id ?? null,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit rating. Please try again.'
            ], 500);
        }
    }
}