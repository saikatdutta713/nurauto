@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
            <h6 class="m-0">Finish Task</h6>
            <a href="{{ route('task.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>

        <!-- Body -->
        <div class="card-body p-4">
            <form action="{{ route('task.finish.update', $task->uid) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Status -->
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-semibold">Status*</label>
                        <select name="status" id="status"
                            class="form-select @error('status') is-invalid @enderror">
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $task->status) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-md-6">
                        <label for="notes" class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Enter task notes"></textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('task.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-sm btn-success">
                        <i class="fas fa-check me-1"></i> Submit Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
