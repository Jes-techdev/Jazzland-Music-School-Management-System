@extends('layouts.dashboard')

@section('page-heading', 'Request a Lesson')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2>Request a Music Lesson</h2>

            <p class="text-muted">
                Submit your preferred lesson details. The school will review
                your request and confirm the schedule.
            </p>

            @if($courses->isEmpty())
                <div class="alert alert-info">
                    There are currently no active courses available.
                </div>
            @else
                <div class="card shadow-sm">
                    <div class="card-body">

                        <form method="POST"
                              action="{{ route('student.appointments.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Course</label>

                                <select name="course_id"
                                        class="form-select"
                                        required>
                                    <option value="">Choose a course</option>

                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}"
                                            data-lesson-type="{{ $course->lesson_type }}"
                                            @selected(old('course_id', $selectedCourseId) == $course->id)>
                                            {{ $course->name }}
                                            ({{ $course->duration_minutes }} minutes)
                                        </option>
                                    @endforeach
                                </select>

                                @error('course_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lesson Type</label>

                                <select name="appointment_type"
                                        id="appointment_type"
                                        class="form-select"
                                        required>
                                    <option value="">Choose lesson type</option>

                                    <option value="individual"
                                        @selected(old('appointment_type') === 'individual')>
                                        Individual lesson
                                    </option>

                                    <option value="group"
                                        @selected(old('appointment_type') === 'group')>
                                        Group lesson
                                    </option>
                                </select>

                                @error('appointment_type')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <div id="lesson-type-help" class="form-text">
                                    Select a course to see its available lesson types.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Preferred Date and Start Time
                                </label>

                                <input type="datetime-local"
                                       name="start_at"
                                       class="form-control"
                                       value="{{ old('start_at') }}"
                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                       required>

                                @error('start_at')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Additional Notes (Optional)
                                </label>

                                <textarea name="notes"
                                          class="form-control"
                                          rows="3">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Submit Lesson Request
                            </button>

                            <a href="{{ route('student.appointments.index') }}"
                               class="btn btn-outline-secondary">
                                My Requests
                            </a>

                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const courseSelect = document.querySelector('[name="course_id"]');
    const typeSelect = document.getElementById('appointment_type');
    const helpText = document.getElementById('lesson-type-help');

    function updateLessonTypes() {
        const selectedOption =
            courseSelect.options[courseSelect.selectedIndex];

        const lessonType = selectedOption?.dataset.lessonType || '';

        const individual = typeSelect.querySelector(
            'option[value="individual"]'
        );

        const group = typeSelect.querySelector(
            'option[value="group"]'
        );

        individual.disabled = !['individual', 'both'].includes(lessonType);
        group.disabled = !['group', 'both'].includes(lessonType);

        if (
            (typeSelect.value === 'individual' && individual.disabled) ||
            (typeSelect.value === 'group' && group.disabled)
        ) {
            typeSelect.value = '';
        }

        if (!lessonType) {
            helpText.textContent =
                'Select a course to see its available lesson types.';
        } else if (lessonType === 'both') {
            helpText.textContent =
                'This course offers individual and group lessons.';
        } else {
            helpText.textContent =
                'This course offers ' + lessonType + ' lessons only.';
        }
    }

    courseSelect.addEventListener('change', updateLessonTypes);

    updateLessonTypes();
});
</script>
@endsection
