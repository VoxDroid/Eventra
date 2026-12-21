<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace App\Livewire;

use App\Models\Category;
use App\Models\Event;
use App\Models\Setting;
use App\Models\Venue;
use App\Services\EventService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Create Event - Eventra')]
#[Layout('layouts.app')]
class EventSubmissionWizard extends Component
{
    use WithFileUploads;

    private bool $syncingDateTimeFields = false;

    public int $currentStep = 1;

    public function mount(): void
    {
        if (!Setting::get('allow_submissions', true)) {
            abort(403, 'Event submissions are currently disabled.');
        }

        if (Auth::user()->status === 'restricted') {
            abort(403, 'Your account is restricted from submitting events.');
        }

        $this->hydrateDateTimePartsFromCombinedValues();
    }

    // Step 1: Basic Info
    #[Rule('required|min:5|max:255')]
    public string $title = '';

    #[Rule('required|unique:events,slug')]
    public string $slug = '';

    #[Rule('required|exists:categories,id')]
    public ?int $category_id = null;

    #[Rule('required|min:50|max:50000')]
    public string $description = '';

    // Step 2: Date & Venue
    public ?string $start_date = null;

    public ?string $end_date = null;

    public ?string $start_date_date = null;

    public ?string $start_date_time = null;

    public ?string $end_date_date = null;

    public ?string $end_date_time = null;

    public ?int $venue_id = null;

    public bool $hasConflict = false;

    // Step 3: Images & Capacity
    #[Rule('required|integer|min:0')]
    public int $max_attendees = 0;

    #[Rule('nullable|image|mimes:jpeg,jpg,png,webp,gif|max:5120')] // 5MB
    public $banner;

    public function updatedTitle($value): void
    {
        $this->slug = Str::slug($value);
    }

    public function updatedVenueId(): void
    {
        $this->checkConflicts();
    }

    public function updatedStartDate(): void
    {
        if (!$this->syncingDateTimeFields) {
            $this->hydrateStartDatePartsFromCombinedValue();
        }

        $this->checkConflicts();
    }

    public function updatedEndDate(): void
    {
        if (!$this->syncingDateTimeFields) {
            $this->hydrateEndDatePartsFromCombinedValue();
        }

        $this->checkConflicts();
    }

    public function updatedStartDateDate(): void
    {
        $this->syncStartDateFromCustomInputs();
    }

    public function updatedStartDateTime(): void
    {
        $this->syncStartDateFromCustomInputs();
    }

    public function updatedEndDateDate(): void
    {
        $this->syncEndDateFromCustomInputs();
    }

    public function updatedEndDateTime(): void
    {
        $this->syncEndDateFromCustomInputs();
    }

    protected function checkConflicts(): void
    {
        if ($this->venue_id && $this->start_date && $this->end_date) {
            // Simple check to ensure basic date-time format before parsing
            if (!\preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $this->start_date) ||
                !\preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $this->end_date)) {
                $this->hasConflict = false;

                return;
            }

            try {
                $start = Carbon::parse($this->start_date);
                $end = Carbon::parse($this->end_date);

                if ($end->lessThanOrEqualTo($start)) {
                    $this->hasConflict = false;

                    return;
                }

                $this->hasConflict = Event::where('venue_id', $this->venue_id)
                    ->where(function ($query) use ($start, $end) {
                        $query->where(function ($rangeQuery) use ($start, $end) {
                            $rangeQuery->where('start_date', '<', $end)
                                ->where('end_date', '>', $start);
                        })->orWhere(function ($openEndedQuery) use ($start, $end) {
                            $openEndedQuery->whereNull('end_date')
                                ->whereBetween('start_date', [$start, $end]);
                        });
                    })
                    ->whereIn('status', ['approved', 'pending'])
                    ->exists();
            } catch (\Throwable $e) {
                // Ignore parsing errors for partial/malformed inputs during typing
                $this->hasConflict = false;
            }
        } else {
            $this->hasConflict = false;
        }
    }

    private function syncStartDateFromCustomInputs(): void
    {
        $this->syncingDateTimeFields = true;
        $this->start_date = $this->composeDateTimeValue($this->start_date_date, $this->start_date_time);
        $this->syncingDateTimeFields = false;

        $this->checkConflicts();
    }

    private function syncEndDateFromCustomInputs(): void
    {
        $this->syncingDateTimeFields = true;
        $this->end_date = $this->composeDateTimeValue($this->end_date_date, $this->end_date_time);
        $this->syncingDateTimeFields = false;

        $this->checkConflicts();
    }

    private function composeDateTimeValue(?string $date, ?string $time): ?string
    {
        if (blank($date) || blank($time)) {
            return null;
        }

        return $date.'T'.$time;
    }

    private function hydrateDateTimePartsFromCombinedValues(): void
    {
        $this->hydrateStartDatePartsFromCombinedValue();
        $this->hydrateEndDatePartsFromCombinedValue();
    }

    private function hydrateStartDatePartsFromCombinedValue(): void
    {
        [$date, $time] = $this->extractDateAndTime($this->start_date);

        $this->start_date_date = $date;
        $this->start_date_time = $time;
    }

    private function hydrateEndDatePartsFromCombinedValue(): void
    {
        [$date, $time] = $this->extractDateAndTime($this->end_date);

        $this->end_date_date = $date;
        $this->end_date_time = $time;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function extractDateAndTime(?string $value): array
    {
        if (blank($value)) {
            return [null, null];
        }

        try {
            $dateTime = Carbon::parse($value);

            return [
                $dateTime->format('Y-m-d'),
                $dateTime->format('H:i'),
            ];
        } catch (\Throwable $e) {
            return [null, null];
        }
    }

    /**
     * @return array<string, string>
     */
    private function getTimeOptions(): array
    {
        $options = [];

        for ($hour = 0; $hour < 24; $hour++) {
            foreach ([0, 15, 30, 45] as $minute) {
                $value = \sprintf('%02d:%02d', $hour, $minute);
                $options[$value] = Carbon::createFromTime($hour, $minute)->format('h:i A');
            }
        }

        return $options;
    }

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'title' => 'required|min:5|max:255',
                'slug' => 'required|unique:events,slug',
                'category_id' => 'required|exists:categories,id',
                'description' => 'required|min:50',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'venue_id' => 'required|exists:venues,id',
            ]);

            $this->validate([
                'start_date' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        try {
                            $date = Carbon::parse($value);
                            if ($date->isPast()) {
                                $fail('The start date must be a date in the future.');
                            }
                        } catch (\Throwable $e) {
                            $fail('The selected start date is not a valid date.');
                        }
                    },
                ],
                'end_date' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        try {
                            $start = Carbon::parse($this->start_date);
                            $end = Carbon::parse($value);
                            if ($end->lessThanOrEqualTo($start)) {
                                $fail('The end date must be a date after the start date.');
                            }
                        } catch (\Throwable $e) {
                            $fail('The selected end date is not a valid date.');
                        }
                    },
                ],
            ]);
        }

        $this->currentStep++;
    }

    public function previousStep(): void
    {
        $this->currentStep = \max(1, $this->currentStep - 1);
    }

    public function submit(EventService $eventService)
    {
        $user = Auth::user();
        abort_unless($user !== null && $user->isActive() && Setting::get('allow_submissions', true), 403);

        if (!app()->environment('testing', 'dusk') && RateLimiter::tooManyAttempts('submissions:'.Auth::id(), 20)) {
            $seconds = RateLimiter::availableIn('submissions:'.Auth::id());
            $this->addError('title', 'Too many event submissions. Please try again in '.\ceil($seconds / 60).' minutes.');

            return;
        }

        $this->validate();

        $eventData = [
            'category_id' => $this->category_id,
            'venue_id' => $this->venue_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->description,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'capacity' => $this->max_attendees,
        ];

        $event = $eventService->submit($eventData, Auth::user());

        RateLimiter::hit('submissions:'.Auth::id(), 3600);

        if ($this->banner) {
            $event->addMedia($this->banner->getRealPath())
                ->toMediaCollection('banner');
        }

        return redirect()->route('events.success');
    }

    public function render()
    {
        return view('livewire.event-submission-wizard', [
            'categories' => Category::all(),
            'venues' => Venue::active()->get(),
            'timeOptions' => $this->getTimeOptions(),
        ]);
    }
}
