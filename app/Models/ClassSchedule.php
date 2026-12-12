<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ClassSchedule extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'admin_id',
        'subject_id',
        'title',
        'mode',
        'scheduled_date',
        'start_time',
        'end_time',
        'meeting_link',
        'location',
        'notes',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
        ];
    }

    /**
     * Course or combo this class schedule belongs to.
     *
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Instructor assigned to teach this scheduled class.
     *
     * @return BelongsTo<Admin, $this>
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Subject covered by this scheduled class.
     *
     * @return BelongsTo<Subject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * Determine whether this class runs online (Google Meet).
     */
    public function isOnline(): bool
    {
        return $this->mode === 'online';
    }

    /**
     * Combined start timestamp in the application timezone (Asia/Dhaka).
     */
    public function startsAt(): Carbon
    {
        $date = $this->scheduled_date ? $this->scheduled_date->format('Y-m-d') : now()->format('Y-m-d');
        $time = substr((string) $this->start_time, 0, 8) ?: '00:00:00';

        return Carbon::parse($date.' '.$time);
    }

    /**
     * Combined end timestamp (defaults to 90 minutes after start when end_time is unset).
     */
    public function endsAt(): Carbon
    {
        if ($this->end_time) {
            $date = $this->scheduled_date ? $this->scheduled_date->format('Y-m-d') : now()->format('Y-m-d');
            $end = Carbon::parse($date.' '.substr((string) $this->end_time, 0, 8));

            return $end->lt($this->startsAt()) ? $end->addDay() : $end;
        }

        return $this->startsAt()->copy()->addMinutes(90);
    }

    /**
     * Determine whether this session is currently live.
     */
    public function isLiveNow(): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'], true)) {
            return false;
        }

        if ($this->status === 'live') {
            return true;
        }

        return $this->status === 'scheduled' && now()->betweenIncluded($this->startsAt(), $this->endsAt());
    }

    /**
     * Determine whether this session is scheduled in the future.
     */
    public function isUpcoming(): bool
    {
        if (in_array($this->status, ['completed', 'cancelled'], true) || $this->isLiveNow()) {
            return false;
        }

        return $this->endsAt()->isFuture();
    }

    /**
     * Effective display status taking current Asia/Dhaka clock into account.
     */
    public function effectiveStatus(): string
    {
        if ($this->isLiveNow()) {
            return 'live';
        }

        return (string) $this->status;
    }

    /**
     * Formatted start-to-end time label (e.g., 08:30 PM or 08:30 PM – 10:00 PM).
     */
    public function timeRangeLabel(): string
    {
        $start = $this->startsAt()->format('h:i A');
        if (! $this->end_time) {
            return $start;
        }

        return $start.' – '.$this->endsAt()->format('h:i A');
    }
}
