<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Venue;
use App\Services\EventService;
use App\Services\VenueConflictService;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class EventSubmissionWizard extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

    public $totalSteps = 4;

    // Step 1: Basic Info
    public $title;

    public $slug;

    public $category_id;

    public $banner_image;

    // Step 2: Time & Location
    public $start_date;

    public $end_date;

    public $venue_id;

    public $capacity = 0;

    // Step 3: Content
    public $content;

    protected function rules()
    {
        if ($this->currentStep === 1) {
            return [
                'title' => 'required|min:5|max:255',
                'slug' => 'required|unique:events,slug',
                'category_id' => 'required|exists:categories,id',
                'banner_image' => 'nullable|image|max:2048', // 2MB Max
            ];
        } elseif ($this->currentStep === 2) {
            return [
                'start_date' => 'required|date|after:now',
                'end_date' => 'required|date|after:start_date',
                'venue_id' => 'required|exists:venues,id',
                'capacity' => 'required|integer|min:0',
            ];
        } elseif ($this->currentStep === 3) {
            return [
                'content' => 'required|min:50',
            ];
        }

        return [];
    }

    public function updatedTitle($value): void
    {
        $this->slug = Str::slug($value);
    }

    public function nextStep(): void
    {
        $this->validate();

        if ($this->currentStep === 2) {
            $conflictService = app(VenueConflictService::class);
            if ($conflictService->hasConflict($this->venue_id, $this->start_date, $this->end_date)) {
                $this->addError('venue_id', 'The selected venue is already booked for this time period.');

                return;
            }
        }

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function submit(): void
    {
        $this->validate();

        $eventService = app(EventService::class);

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id,
            'venue_id' => $this->venue_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'capacity' => $this->capacity,
            'content' => $this->content,
        ];

        $event = $eventService->createEvent($data, auth()->user());

        if ($this->banner_image) {
            $event->addMedia($this->banner_image->getRealPath())
                ->toMediaCollection('banner');
        }

        session()->flash('message', 'Your event has been submitted for review.');
        $this->redirect('/events/success');
    }

    public function render()
    {
        return view('livewire.event-submission-wizard', [
            'categories' => Category::all(),
            'venues' => Venue::where('is_active', true)->get(),
        ]);
    }
}
