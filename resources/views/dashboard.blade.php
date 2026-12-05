@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.dashboard') }}</h4>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i> {{ __('messages.borrow_item') }}
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">{{ __('messages.items') }}</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_items'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">{{ __('messages.stock') }}</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['available_stock'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">{{ __('messages.status_approved') }}</div>
            <div class="fs-3 fw-bold text-info">{{ $stats['active_borrowings'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small">{{ __('messages.status_pending') }}</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['pending_requests'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">
                <i class="bi bi-megaphone me-1 text-primary"></i> {{ __('messages.announcements') }}
            </div>
            <div class="list-group list-group-flush">
                @forelse($announcements as $ann)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">{{ $ann->title }}</span>
                            <span class="badge bg-{{ $ann->type === 'rule' ? 'danger' : ($ann->type === 'maintenance' ? 'warning text-dark' : 'info text-dark') }}">
                                {{ strtoupper($ann->type) }}
                            </span>
                        </div>
                        <p class="small text-muted mb-0 mt-1">{{ $ann->content }}</p>
                    </div>
                @empty
                    <div class="list-group-item text-muted small">-</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">{{ __('messages.borrowings') }}</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.items') }}</th>
                            @if(auth()->user()->isAdmin()) <th>{{ __('messages.name') }}</th> @endif
                            <th>{{ __('messages.quantity') }}</th>
                            <th>{{ __('messages.return_date') }}</th>
                            <th>{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBorrowings as $b)
                        <tr>
                            <td>{{ $b->item->name }}</td>
                            @if(auth()->user()->isAdmin()) <td>{{ $b->user->name }}</td> @endif
                            <td>{{ $b->quantity }}</td>
                            <td>{{ $b->return_date->format('Y-m-d') }}</td>
                            <td>
                                @include('borrowings._status_badge', ['borrowing' => $b])
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection