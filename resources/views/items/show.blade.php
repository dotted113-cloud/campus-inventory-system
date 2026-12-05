@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <img src="{{ $item->photo ? asset('storage/' . $item->photo) : 'https://placehold.co/800x400?text=Equipment' }}"
                 class="card-img-top object-fit-cover" style="max-height: 320px;" alt="{{ $item->name }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-secondary">{{ $item->category->name }}</span>
                    <span class="badge bg-{{ $item->condition === 'good' ? 'success' : ($item->condition === 'needs_repair' ? 'warning text-dark' : 'danger') }}">
                        {{ __('messages.cond_' . $item->condition) }}
                    </span>
                </div>
                <h4 class="card-title">{{ $item->name }}</h4>
                <p class="text-muted">{{ $item->description ?? '-' }}</p>
                <p class="fw-bold">
                    {{ __('messages.stock') }}: <span class="text-{{ $item->stock > 0 ? 'success' : 'danger' }}">{{ $item->stock }} / {{ $item->total_stock }}</span>
                </p>

                <div class="d-flex gap-2">
                    @if($item->stock > 0 && $item->condition !== 'damaged')
                        <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}" class="btn btn-primary">
                            {{ __('messages.borrow_item') }}
                        </a>
                    @endif
                    <a href="{{ route('items.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection