@extends('layouts.dashboard')

@section('content')

<h3 class="mb-1">Edit Appointment</h3>
<p class="text-muted mb-4">
    Update appointment #{{ $appointment->id }}
</p>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">

        <form method="POST"
              action="{{ route('manager.appointments.update', $appointment) }}">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Course</label>
                    <select name="course_id" class="form-select" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}"
                                @selected(old('course_id', $appointment->course_id) == $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Appointment Type</label>
                    <select name="appointment_type" class="form-select" required>
                        <option value="individual"
                            @selected(old('appointment_type', $appointment->appointment_type) === 'individual')>
                            Individual
                        </option>
                        <option value="group"
                            @selected(old('appointment_type', $appointment->appointment_type) === 'group')>
                            Group
                        </option>
                    </select>

                    <small class="text-muted">
                        <strong>Individual:</strong> A lesson for one student.
                        <br>
                        <strong>Group:</strong> A lesson that can accommodate multiple students.
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Start</label>
                    <input type="datetime-local"
                           name="start_at"
                           class="form-control"
                           value="{{ old('start_at', $appointment->start_at->format('Y-m-d\TH:i')) }}"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">End</label>
                    <input type="datetime-local"
                           name="end_at"
                           class="form-control"
                           value="{{ old('end_at', $appointment->end_at->format('Y-m-d\TH:i')) }}"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Group Capacity</label>
                    <input type="number"
                        name="capacity"
                        class="form-control"
                        min="1"
                        value="{{ old('capacity', $appointment->capacity) }}"
                        placeholder="Leave blank to use course default">

                    <small class="text-muted">
                        Capacity applies to group lessons. Individual lessons automatically
                        have capacity 1. Leave blank to use the course's default group capacity.
                    </small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text"
                           name="location"
                           class="form-control"
                           value="{{ old('location', $appointment->location) }}">
                </div>

                {{-- Students --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Students</label>

                    <div class="border rounded p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">
                            Individual: select exactly one student.
                            <br>
                            Group: select one or more students.
                        </small>

                            <small class="text-primary" id="student-count">
                                0 selected
                            </small>
                        </div>

                        <div style="max-height: 220px; overflow-y: auto;">
                            @foreach($students as $student)
                                <div class="form-check mb-2">
                                    <input class="form-check-input student-checkbox"
                                           type="checkbox"
                                           name="student_ids[]"
                                           value="{{ $student->id }}"
                                           id="student_{{ $student->id }}"
                                           @checked(in_array(
                                               $student->id,
                                               old('student_ids', $appointment->students->pluck('id')->all())
                                           ))>

                                    <label class="form-check-label"
                                           for="student_{{ $student->id }}">
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @error('student_ids')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @error('student_ids.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Instructors --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Instructors</label>

                    <div class="border rounded p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">
                            Select one or more instructors. All selected instructors must be
                            qualified and available for the appointment.
                        </small>

                            <small class="text-primary" id="instructor-count">
                                0 selected
                            </small>
                        </div>

                        <div style="max-height: 220px; overflow-y: auto;">
                            @foreach($instructors as $instructor)
                                <div class="form-check mb-2">
                                    <input class="form-check-input instructor-checkbox"
                                           type="checkbox"
                                           name="instructor_ids[]"
                                           value="{{ $instructor->id }}"
                                           id="instructor_{{ $instructor->id }}"
                                           @checked(in_array(
                                               $instructor->id,
                                               old('instructor_ids', $appointment->instructors->pluck('id')->all())
                                           ))>

                                    <label class="form-check-label"
                                           for="instructor_{{ $instructor->id }}">
                                        {{ $instructor->first_name }}
                                        {{ $instructor->last_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @error('instructor_ids')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @error('instructor_ids.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $appointment->notes) }}</textarea>
                </div>

            </div>

            <button class="btn btn-primary">Save Changes</button>

            <a href="{{ route('manager.appointments.show', $appointment) }}"
               class="btn btn-outline-secondary">
                Back
            </a>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        function updateCount(selector, counterId, label) {
            const selected = document.querySelectorAll(selector + ':checked');
            const counter = document.getElementById(counterId);

            if (counter) {
                counter.textContent = selected.length + ' ' + label + ' selected';
            }
        }

        function updateAllCounts() {
            updateCount('.student-checkbox', 'student-count', 'students');
            updateCount('.instructor-checkbox', 'instructor-count', 'instructors');
        }

        document.querySelectorAll('.student-checkbox, .instructor-checkbox')
            .forEach(function (checkbox) {
                checkbox.addEventListener('change', updateAllCounts);
            });

        updateAllCounts();
    });
</script>

@endsection
