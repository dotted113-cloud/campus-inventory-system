@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.borrowings') }}</h4>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm">+ {{ __('messages.borrow_item') }}</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    @if(auth()->user()->isAdmin()) <th>{{ __('messages.name') }} (NIM)</th> @endif
                    <th>{{ __('messages.items') }}</th>
                    <th>{{ __('messages.quantity') }}</th>
                    <th>{{ __('messages.borrow_date') }}</th>
                    <th>{{ __('messages.return_date') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    @if(auth()->user()->isAdmin()) <th>{{ __('messages.actions') }}</th> @endif
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    @if(auth()->user()->isAdmin())
                        <td>{{ $b->user->name }}<br><small class="text-muted">{{ $b->user->nim }}</small></td>
                    @endif
                    <td>
                        <strong>{{ $b->item->name }}</strong>
                        @if($b->notes) <div class="small text-muted">{{ $b->notes }}</div> @endif
                    </td>
                    <td>{{ $b->quantity }}</td>
                    <td>{{ $b->borrow_date->format('Y-m-d') }}</td>
                    <td>{{ $b->return_date->format('Y-m-d') }}</td>
                    <td>@include('borrowings._status_badge', ['borrowing' => $b])</td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        @if($b->status === 'pending')
                            <form action="{{ route('borrowings.approve', $b) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm">{{ __('messages.approve') }}</button>
                            </form>
                            <form action="{{ route('borrowings.reject', $b) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-danger btn-sm">{{ __('messages.reject') }}</button>
                            </form>
                        @elseif($b->status === 'approved')
                            <form action="{{ route('borrowings.return', $b) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-info btn-sm text-white">{{ __('messages.mark_returned') }}</button>
                            </form>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $borrowings->links() }}</div>
@endsection