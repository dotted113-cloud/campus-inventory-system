@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.items') }}</h4>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">+ {{ __('messages.save') }}</a>
    @endif
</div>

<form method="GET" action="{{ route('items.index') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('messages.search') }}">
    </div>
    <div class="col-md-4">
        <select name="category_id" class="form-select">
            <option value="">{{ __('messages.all_categories') }}</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-secondary w-100">{{ __('messages.filter') }}</button>
    </div>
</form>

<div class="row g-3">
    @foreach($items as $item)
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ $item->photo ? asset('storage/' . $item->photo) : 'https://placehold.co/600x360?text=Equipment' }}"
                 class="card-img-top object-fit-cover" style="height: 180px;" alt="{{ $item->name }}">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <span class="badge bg-secondary">{{ $item->category->name }}</span>
                    <span class="badge bg-{{ $item->condition === 'good' ? 'success' : ($item->condition === 'needs_repair' ? 'warning text-dark' : 'danger') }}">
                        {{ __('messages.cond_' . $item->condition) }}
                    </span>
                </div>
                <h5 class="card-title mt-1">{{ $item->name }}</h5>
                <p class="small text-muted flex-grow-1">{{ Str::limit($item->description, 80) }}</p>
                <div class="fw-bold mb-2">
                    {{ __('messages.stock') }}: <span class="text-{{ $item->stock > 0 ? 'success' : 'danger' }}">{{ $item->stock }} / {{ $item->total_stock }}</span>
                </div>

                <div class="d-flex gap-2">
                    @if($item->stock > 0 && $item->condition !== 'damaged')
                        <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}" class="btn btn-primary btn-sm flex-grow-1">
                            {{ __('messages.borrow_item') }}
                        </a>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.edit') }}</a>
                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete item?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">{{ __('messages.delete') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection