@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">{{ __('messages.borrow_item') }}</div>
            <div class="card-body">
                <form action="{{ route('borrowings.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.items') }}</label>
                        <select name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                            <option value="">-- Select --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" @selected(old('item_id', $selectedItemId) == $item->id)>
                                    {{ $item->name }} ({{ __('messages.stock') }}: {{ $item->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.quantity') }}</label>
                            <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.borrow_date') }}</label>
                            <input type="date" name="borrow_date" min="{{ date('Y-m-d') }}" value="{{ old('borrow_date', date('Y-m-d')) }}" class="form-control @error('borrow_date') is-invalid @enderror" required>
                            @error('borrow_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('messages.return_date') }}</label>
                            <input type="date" name="return_date" min="{{ date('Y-m-d') }}" value="{{ old('return_date', date('Y-m-d', strtotime('+2 days'))) }}" class="form-control @error('return_date') is-invalid @enderror" required>
                            @error('return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.notes') }}</label>
                        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
                        <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection