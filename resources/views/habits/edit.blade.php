@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-pencil-square me-1"></i> Edit Habit</h4>

            <form action="{{ route('habits.update', $habit) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Habit Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $habit->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $habit->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Color Theme</label>
                        <select name="color" class="form-select">
                            <option value="primary" class="text-primary" {{ $habit->color === 'primary' ? 'selected' : '' }}>Blue</option>
                            <option value="success" class="text-success" {{ $habit->color === 'success' ? 'selected' : '' }}>Green</option>
                            <option value="danger" class="text-danger" {{ $habit->color === 'danger' ? 'selected' : '' }}>Red</option>
                            <option value="warning" class="text-warning" {{ $habit->color === 'warning' ? 'selected' : '' }}>Orange</option>
                            <option value="info" class="text-info" {{ $habit->color === 'info' ? 'selected' : '' }}>Cyan</option>
                            <option value="dark" class="text-dark" {{ $habit->color === 'dark' ? 'selected' : '' }}>Black</option>
                            <option value="secondary" class="text-secondary" {{ $habit->color === 'secondary' ? 'selected' : '' }}>Gray</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Icon</label>
                        <select name="icon" class="form-select">
                            <option value="check-circle" {{ $habit->icon === 'check-circle' ? 'selected' : '' }}>Check Circle</option>
                            <option value="activity" {{ $habit->icon === 'activity' ? 'selected' : '' }}>Pulse</option>
                            <option value="book" {{ $habit->icon === 'book' ? 'selected' : '' }}>Book</option>
                            <option value="cup-hot" {{ $habit->icon === 'cup-hot' ? 'selected' : '' }}>Cup</option>
                            <option value="bicycle" {{ $habit->icon === 'bicycle' ? 'selected' : '' }}>Bicycle</option>
                            <option value="heart" {{ $habit->icon === 'heart' ? 'selected' : '' }}>Heart</option>
                            <option value="moon" {{ $habit->icon === 'moon' ? 'selected' : '' }}>Moon</option>
                            <option value="sun" {{ $habit->icon === 'sun' ? 'selected' : '' }}>Sun</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Frequency</label>
                        <select name="frequency" class="form-select">
                            <option value="daily" {{ $habit->frequency === 'daily' ? 'selected' : '' }}>Daily</option>
                            <option value="weekly" {{ $habit->frequency === 'weekly' ? 'selected' : '' }}>Weekly</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Target Count</label>
                        <input type="number" name="target_count" class="form-control" min="1" max="100" value="{{ old('target_count', $habit->target_count) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Reminder Time</label>
                    <input type="time" name="reminder_time" class="form-control" value="{{ old('reminder_time', $habit->reminder_time ? \Carbon\Carbon::parse($habit->reminder_time)->format('H:i') : '') }}">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('habits.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Habit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
