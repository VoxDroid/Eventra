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

    public int $currentStep = 1;

    public function mount(): void
    {
        if (Auth::user()->status === 'restricted') {
            abort(403, 'Your account is restricted from submitting events.');
        }
    }

    // Step 1: Basic Info
    #[Rule('required|min:5|max:255')]
    public string $title = '';

    #[Rule('required|unique:events,slug')]
    public string $slug = '';

    #[Rule('required|exists:categories,id')]
    public ?int $category_id = null;

    #[Rule('required|min:50')]
    public string $description = '';

    // Step 2: Date & Venue
    public ?string $start_date = null;

    public ?string $end_date = null;

    public ?int $venue_id = null;

    public bool $hasConflict = false;

    // Step 3: Images & Capacity
    #[Rule('required|integer|min:0')]
    public int $max_attendees = 0;

    #[Rule('nullable|image|max:10240')] // 10MB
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
        $this->checkConflicts();
    }

    public function updatedEndDate(): void
    {
        $this->checkConflicts();
    }

    protected function checkConflicts(): void
    {
        if ($this->venue_id && $this->start_date && $this->end_date) {
            // Simple check to ensure basic date-time format before parsing
            if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $this->start_date) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $this->end_date)) {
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
                            if ($end->isBefore($start)) {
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
        $this->currentStep--;
    }

    public function submit(EventService $eventService)
    {
        if (!app()->environment('testing', 'dusk') && RateLimiter::tooManyAttempts('submissions:'.Auth::id(), 20)) {
            $seconds = RateLimiter::availableIn('submissions:'.Auth::id());
            $this->addError('title', 'Too many event submissions. Please try again in '.ceil($seconds / 60).' minutes.');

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
        ]);
    }
}
