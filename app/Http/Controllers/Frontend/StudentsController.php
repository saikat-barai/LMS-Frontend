<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ClassStatus;
use App\Http\Controllers\Controller;
use App\Models\AcademicClass;
use App\Models\Batch;
use App\Models\ClassSchedule;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\StudentPayment;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentsController extends Controller
{
    public function __construct(public ImageUploadService $imageUploadService) {}

    public function login(Request $request): View|RedirectResponse
    {
        if (Auth::guard('student')->check()) {
            return redirect()->to($this->safeRedirectUrl($request->query('redirect')));
        }

        return view('frontend.student.login', [
            'redirectUrl' => $request->query('redirect'),
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim((string) $validated['identity']);

        $student = Student::query()
            ->where('phone', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (! $student || ! Hash::check((string) $validated['password'], (string) $student->password)) {
            return back()
                ->withInput($request->only('identity', 'remember', 'redirect'))
                ->withErrors(['identity' => 'Invalid phone/email or password.']);
        }

        if ($student->status !== ClassStatus::Active) {
            return back()
                ->withInput($request->only('identity', 'remember', 'redirect'))
                ->withErrors(['identity' => 'Your student account is currently inactive. Please contact support.']);
        }

        Auth::guard('student')->login($student, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()
            ->to($this->safeRedirectUrl($request->input('redirect')))
            ->with('success', 'Welcome back, '.$student->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('student.login')
            ->with('success', 'Signed out successfully.');
    }

    public function register(Request $request): View|RedirectResponse
    {
        if (Auth::guard('student')->check()) {
            return redirect()->to($this->safeRedirectUrl($request->query('redirect')));
        }

        [$classes, $batches] = $this->loadActiveClassesAndBatches();

        return view('frontend.student.register', [
            'classes' => $classes,
            'batches' => $batches,
            'redirectUrl' => $request->query('redirect'),
        ]);
    }

    public function registerStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:students,phone'],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:students,email'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
            'institution' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imagePath = $this->imageUploadService->uploadWebp($request->file('profile_image'), 'students');
        }

        $email = isset($validated['email']) && trim((string) $validated['email']) !== ''
            ? trim((string) $validated['email'])
            : null;

        $student = Student::query()->create([
            'student_code' => Student::generateStudentCode(),
            'name' => trim((string) $validated['name']),
            'phone' => trim((string) $validated['phone']),
            'guardian_phone' => trim((string) $validated['guardian_phone']),
            'whatsapp_number' => trim((string) $validated['whatsapp_number']),
            'email' => $email,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'class_id' => (int) $validated['class_id'],
            'batch_id' => ! empty($validated['batch_id']) ? (int) $validated['batch_id'] : null,
            'institution' => trim((string) $validated['institution']),
            'address' => trim((string) $validated['address']),
            'profile_image' => $imagePath,
            'password' => $validated['password'],
            'status' => ClassStatus::Active->value,
        ]);

        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return redirect()
            ->to($this->safeRedirectUrl($request->input('redirect')))
            ->with('success', 'Student registration completed! Your ID is #'.$student->student_code);
    }

    public function dashboard(): View
    {
        return view('frontend.student.dashboard', $this->loadStudentPortalData());
    }

    public function courses(): View
    {
        return view('frontend.student.courses', $this->loadStudentPortalData());
    }

    public function exams(): View
    {
        return view('frontend.student.exams');
    }

    public function resources(): View
    {
        return view('frontend.student.resources');
    }

    public function orders(): View
    {
        return view('frontend.student.orders', $this->loadStudentPortalData());
    }

    public function orderDetails(): View
    {
        return view('frontend.student.order-details');
    }

    public function notifications(): View
    {
        return view('frontend.student.notifications', $this->loadStudentPortalData());
    }

    public function profile(): View
    {
        [$classes, $batches] = $this->loadActiveClassesAndBatches();

        return view('frontend.student.profile', [
            'classes' => $classes,
            'batches' => $batches,
        ]);
    }

    public function profileUpdate(Request $request): RedirectResponse
    {
        /** @var Student|null $student */
        $student = Auth::guard('student')->user();
        if (! $student) {
            return redirect()
                ->route('student.login')
                ->withErrors(['identity' => 'Please sign in to update your profile.']);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', Rule::unique('students', 'phone')->ignore($student->id)],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student->id)],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'batch_id' => ['nullable', 'integer', 'exists:batches,id'],
            'institution' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $student->profile_image;
        if ($request->hasFile('profile_image')) {
            $this->imageUploadService->delete($student->profile_image);
            $imagePath = $this->imageUploadService->uploadWebp($request->file('profile_image'), 'students');
        }

        $email = isset($validated['email']) && trim((string) $validated['email']) !== ''
            ? trim((string) $validated['email'])
            : null;

        $student->update([
            'name' => trim((string) $validated['name']),
            'phone' => trim((string) $validated['phone']),
            'guardian_phone' => trim((string) $validated['guardian_phone']),
            'whatsapp_number' => trim((string) $validated['whatsapp_number']),
            'email' => $email,
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'class_id' => (int) $validated['class_id'],
            'batch_id' => ! empty($validated['batch_id']) ? (int) $validated['batch_id'] : null,
            'institution' => trim((string) $validated['institution']),
            'address' => trim((string) $validated['address']),
            'profile_image' => $imagePath,
        ]);

        return back()->with('success', 'Profile information updated successfully.');
    }

    public function passwordUpdate(Request $request): RedirectResponse
    {
        /** @var Student|null $student */
        $student = Auth::guard('student')->user();
        if (! $student) {
            return redirect()
                ->route('student.login')
                ->withErrors(['identity' => 'Please sign in to change your password.']);
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check((string) $validated['current_password'], (string) $student->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $student->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Load active academic classes and batches for student forms.
     *
     * @return array{0: Collection<int, AcademicClass>, 1: Collection<int, Batch>}
     */
    private function loadActiveClassesAndBatches(): array
    {
        $classes = Schema::hasTable('classes')
            ? AcademicClass::query()
                ->where('status', ClassStatus::Active)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        $batches = Schema::hasTable('batches')
            ? Batch::query()
                ->with('academicClass')
                ->where('status', ClassStatus::Active)
                ->orderBy('sort_order', 'asc')
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return [$classes, $batches];
    }

    /**
     * Load authenticated student's real enrollments, payments, class schedules, and alerts.
     *
     * @return array{
     *     student: Student|null,
     *     enrollments: Collection<int, Enrollment>,
     *     payments: Collection<int, StudentPayment>,
     *     totalPayable: int,
     *     totalPaid: int,
     *     totalDue: int,
     *     liveSchedules: Collection<int, ClassSchedule>,
     *     upcomingSchedules: Collection<int, ClassSchedule>,
     *     pastSchedules: Collection<int, ClassSchedule>,
     *     studentNotifications: Collection<int, array<string, mixed>>
     * }
     */
    private function loadStudentPortalData(): array
    {
        /** @var Student|null $student */
        $student = Auth::guard('student')->user();

        if (! $student || ! Schema::hasTable('enrollments')) {
            return [
                'student' => $student,
                'enrollments' => collect(),
                'payments' => collect(),
                'totalPayable' => 0,
                'totalPaid' => 0,
                'totalDue' => 0,
                'liveSchedules' => collect(),
                'upcomingSchedules' => collect(),
                'pastSchedules' => collect(),
                'studentNotifications' => collect(),
            ];
        }

        $enrollments = $student->enrollments()
            ->with(['course.academicClass', 'course.batch', 'course.instructors', 'payments'])
            ->latest('enrolled_at')
            ->get();

        $payments = Schema::hasTable('student_payments')
            ? $student->payments()
                ->with(['course', 'enrollment'])
                ->latest('paid_at')
                ->get()
            : collect();

        $enrolledCourseIds = $enrollments
            ->where('status', '!=', 'cancelled')
            ->pluck('course_id')
            ->unique()
            ->values()
            ->all();

        $allSchedules = (Schema::hasTable('class_schedules') && count($enrolledCourseIds) > 0)
            ? ClassSchedule::query()
                ->whereIn('course_id', $enrolledCourseIds)
                ->where('status', '!=', 'cancelled')
                ->with(['course', 'instructor', 'subject'])
                ->orderBy('scheduled_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->get()
            : collect();

        $liveSchedules = $allSchedules->filter(fn (ClassSchedule $s): bool => $s->isLiveNow())->values();
        $upcomingSchedules = $allSchedules->filter(fn (ClassSchedule $s): bool => $s->isUpcoming())->values();
        $pastSchedules = $allSchedules
            ->reject(fn (ClassSchedule $s): bool => $s->isLiveNow() || $s->isUpcoming())
            ->values();

        $studentNotifications = collect();

        foreach ($liveSchedules as $live) {
            $studentNotifications->push([
                'type' => 'live',
                'badge' => 'LIVE NOW',
                'title' => $live->title,
                'course' => $live->course?->title ?? 'Enrolled Course',
                'message' => $live->isOnline()
                    ? 'Class is currently live on Google Meet ('.$live->timeRangeLabel().').'
                    : 'Offline class is running now'.($live->location ? ' at '.$live->location : '').'.',
                'time_label' => 'Live Now',
                'action_label' => $live->isOnline() && $live->meeting_link ? 'Join Google Meet' : 'Open Classroom',
                'action_url' => $live->isOnline() && $live->meeting_link ? $live->meeting_link : route('student.classroom'),
                'external' => $live->isOnline() && ! empty($live->meeting_link),
            ]);
        }

        foreach ($upcomingSchedules->take(6) as $upcoming) {
            $dateText = $upcoming->scheduled_date?->isToday()
                ? 'Today'
                : ($upcoming->scheduled_date?->isTomorrow() ? 'Tomorrow' : ($upcoming->scheduled_date?->format('d M Y') ?? ''));

            $studentNotifications->push([
                'type' => 'schedule',
                'badge' => $upcoming->isOnline() ? 'Online Class' : 'Campus Class',
                'title' => $upcoming->title,
                'course' => $upcoming->course?->title ?? 'Enrolled Course',
                'message' => $upcoming->isOnline()
                    ? "Scheduled for {$dateText} at {$upcoming->timeRangeLabel()} via Google Meet."
                    : "Scheduled for {$dateText} at {$upcoming->timeRangeLabel()}".($upcoming->location ? " ({$upcoming->location})" : '').'.',
                'time_label' => trim($dateText.' • '.$upcoming->startsAt()->format('h:i A')),
                'action_label' => 'View Schedule',
                'action_url' => route('student.classroom'),
                'external' => false,
            ]);
        }

        foreach ($enrollments->filter(fn ($e): bool => (int) $e->due_amount > 0) as $dueEnrollment) {
            $studentNotifications->push([
                'type' => 'payment',
                'badge' => 'Payment Alert',
                'title' => 'Due Balance: ৳'.number_format($dueEnrollment->due_amount),
                'course' => $dueEnrollment->course?->title ?? 'Course Tuition',
                'message' => 'Your tuition balance of ৳'.number_format($dueEnrollment->due_amount).' for '.($dueEnrollment->course?->title ?? 'course').' is pending.',
                'time_label' => '#'.$dueEnrollment->enrollment_code,
                'action_label' => 'View Payment',
                'action_url' => route('student.orders'),
                'external' => false,
            ]);
        }

        return [
            'student' => $student,
            'enrollments' => $enrollments,
            'payments' => $payments,
            'totalPayable' => (int) $enrollments->sum('payable_amount'),
            'totalPaid' => (int) $enrollments->sum('paid_amount'),
            'totalDue' => (int) $enrollments->sum('due_amount'),
            'liveSchedules' => $liveSchedules,
            'upcomingSchedules' => $upcomingSchedules,
            'pastSchedules' => $pastSchedules,
            'studentNotifications' => $studentNotifications,
        ];
    }

    /**
     * Validate and resolve a safe internal redirect target after student authentication.
     */
    private function safeRedirectUrl(?string $redirect): string
    {
        $trimmed = trim((string) $redirect);
        if ($trimmed === '') {
            return route('student.dashboard');
        }

        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        $parsedTarget = parse_url($trimmed);
        if (is_array($parsedTarget) && isset($parsedTarget['host'])) {
            $requestHost = request()->getHost();
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

            if (
                strcasecmp((string) $parsedTarget['host'], $requestHost) === 0
                || ($appHost && strcasecmp((string) $parsedTarget['host'], (string) $appHost) === 0)
            ) {
                return $trimmed;
            }
        }

        return route('student.dashboard');
    }

    public function classroom(): View
    {
        return view('frontend.student.classroom', $this->loadStudentPortalData());
    }

    public function examRoom(): View
    {
        return view('frontend.student.exam-room');
    }
}
