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
    #[Rule('nullable|integer|min:1')]
    public ?int $max_attendees = null;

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

    protected function checkConflicts()
    {
        if ($this->venue_id && $this->start_date && $this->end_date) {
            $start = Carbon::parse($this->start_date);
            $end = Carbon::parse($this->end_date);

            $this->hasConflict = Event::where('venue_id', $this->venue_id)
                ->where(function ($query) use ($start, $end) {
                    $query->whereBetween('start_date', [$start, $end])
                        ->orWhereBetween('end_date', [$start, $end])
                        ->orWhere(function ($q) use ($start, $end) {
                            $q->where('start_date', '<=', $start)
                                ->where('end_date', '>=', $end);
                        });
                })
                ->whereIn('status', ['approved', 'pending'])
                ->exists();
        }
    }

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            $this->validateOnly('title');
            $this->validateOnly('slug');
            $this->validateOnly('category_id');
            $this->validateOnly('description');
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'start_date' => 'required|date|after:now',
                'end_date' => 'required|date|after:start_date',
                'venue_id' => 'required|exists:venues,id',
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
        if (RateLimiter::tooManyAttempts('submissions:'.Auth::id(), 3)) {
            $this->addError('title', 'Too many event submissions. Please try again in an hour.');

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
