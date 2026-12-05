@if($borrowing->isOverdue())
    <span class="badge bg-danger">{{ __('messages.status_overdue') }}</span>
@else
    @php
        $colors = [
            'pending' => 'warning text-dark',
            'approved' => 'primary',
            'rejected' => 'secondary',
            'returned' => 'success',
        ];
    @endphp
    <span class="badge bg-{{ $colors[$borrowing->status] ?? 'secondary' }}">
        {{ __('messages.status_' . $borrowing->status) }}
    </span>
@endif