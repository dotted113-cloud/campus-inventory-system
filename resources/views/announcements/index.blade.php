@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.announcements') }}</h4>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('announcements.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> {{ __('messages.save') }}
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.title') }}</th>
                    <th>{{ __('messages.type') }}</th>
                    <th>{{ __('messages.content') }}</th>
                    @if(auth()->user()->isAdmin())
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $ann)
                <tr>
                    <td class="fw-bold">{{ $ann->title }}</td>
                    <td>
                        <span class="badge bg-{{ $ann->type === 'rule' ? 'danger' : ($ann->type === 'maintenance' ? 'warning text-dark' : 'info text-dark') }}">
                            {{ strtoupper($ann->type) }}
                        </span>
                    </td>
                    <td>{{ $ann->content }}</td>
                    @if(auth()->user()->isAdmin())
                        <td>
                            <span class="badge bg-{{ $ann->is_active ? 'success' : 'secondary' }}">
                                {{ $ann->is_active ? __('messages.active') : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('announcements.edit', $ann) }}" class="btn btn-outline-secondary btn-sm">
                                {{ __('messages.edit') }}
                            </a>
                            <form action="{{ route('announcements.destroy', $ann) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this announcement?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">{{ __('messages.delete') }}</button>
                            </form>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->isAdmin() ? 5 : 3 }}" class="text-center text-muted py-4">-</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $announcements->links() }}</div>
@endsection