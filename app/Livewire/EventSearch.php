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
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class EventSearch extends Component
{
    use WithPagination;

    #[Url(as: 'q', history: true)]
    public string $search = '';

    #[Url(as: 'category', history: true)]
    public ?int $categoryId = null;

    #[Url(as: 'venue', history: true)]
    public ?int $venueId = null;

    #[Url(as: 'from', history: true)]
    public ?string $dateFrom = null;

    #[Url(as: 'to', history: true)]
    public ?string $dateTo = null;

    #[Url(history: true)]
    public string $sort = 'newest';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatedVenueId(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'categoryId', 'venueId', 'dateFrom', 'dateTo', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $events = Event::query()
            ->approved()
            ->search($this->search)
            ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
            ->when($this->venueId, fn ($query) => $query->where('venue_id', $this->venueId))
            ->when($this->dateFrom !== null && \preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->dateFrom) === 1, fn ($query) => $query->whereDate('start_date', '>=', $this->dateFrom))
            ->when($this->dateTo !== null && \preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->dateTo) === 1, fn ($query) => $query->whereDate('start_date', '<=', $this->dateTo))
            ->when($this->sort === 'newest', fn ($query) => $query->latest())
            ->when($this->sort === 'oldest', fn ($query) => $query->oldest())
            ->when($this->sort === 'upcoming', fn ($query) => $query->where('start_date', '>=', now())->oldest('start_date'))
            // ->when($this->sort === 'popular', fn($query) => $query->withCount('attendees')->orderByDesc('attendees_count'))
            ->paginate(12);

        return view('livewire.event-search', [
            'events' => $events,
            'categories' => Category::all(),
            'venues' => Venue::all(),
        ]);
    }
}
