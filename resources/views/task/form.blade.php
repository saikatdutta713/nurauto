@extends('layouts.app')

@section('content')
<div class="container px-2">
    <div class="card p-0 rounded-2 shadow-sm">
        <!-- Header -->
        <div class="p-2 d-flex justify-content-between align-items-center flex-wrap border-bottom">
            <h6 class="m-0">
                @if (!isset($task))
                    Task Creation
                @elseif (in_array($task->status, ['not_fully_completed']))
                    Re Assign Task
                @else
                    Edit Task
                @endif
            </h6>
            <div>
                <a href="{{ route('task.index') }}" class="btn btn-sm btn-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body p-3">
            <form action="{{ isset($task) ? route('task.update', $task->uid) : route('task.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($task))
                    @method('PUT')
                @endif

                <!-- Task Info -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary border-bottom pb-2 mb-3">Task Info</h6>
                    </div>

                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label fw-semibold">Title*</label>
                        <input type="text" name="title" id="title" 
                            value="{{ old('title', $task->title ?? '') }}"
                            class="form-control @error('title') is-invalid @enderror" 
                            placeholder="Enter task title">
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-md-6 mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" id="description"
                            value="{{ old('description', isset($task) ? $task->getMeta('description') : '') }}"
                            class="form-control @error('description') is-invalid @enderror" 
                            placeholder="Enter task description">
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deadline -->
                    <div class="col-md-6 mb-3">
                        <label for="deadline" class="form-label fw-semibold">Deadline*</label>
                        <input type="date" name="deadline" id="deadline"
                            value="{{ old('deadline', isset($task) ? $task->getMeta('deadline') : '') }}"
                            class="form-control @error('deadline') is-invalid @enderror">
                        @error('deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Assigned To -->
                    <div class="col-md-6 mb-3">
                        <label for="assigned_to" class="form-label fw-semibold">Assign To*</label>
                        <select name="assigned_to" id="assigned_to" 
                            class="form-select select2 @error('assigned_to') is-invalid @enderror">
                            <option value="">-- Select User --</option>
                            @foreach($assignableUsers as $user)
                                <option value="{{ $user->id }}" 
                                    data-brokers='@json($user->brokers)'
                                    {{ old('assigned_to', isset($task) ? $task->getMeta('assigned_to') : '') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Brokers (hidden by default) -->
                    <div class="col-md-6 mb-3" id="broker-wrapper" style="display:none;">
                        <label class="form-label fw-semibold">Select Broker(s)</label>
                        <div id="brokers" class="d-flex flex-column gap-1" style="max-height: 150px; overflow-y: auto; border: 1px solid #ced4da; padding: 8px; border-radius: 4px;">
                            <!-- checkboxes will be filled by JS -->
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status*</label>
                        <select name="status" id="status"
                            class="form-select @error('status') is-invalid @enderror">
                            <option value="pending" {{ old('status', $task->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status', $task->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="not_fully_completed" {{ old('status', $task->status ?? '') == 'not_fully_completed' ? 'selected' : '' }}>Not Fully Completed</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-6 mb-3">
                        <label for="attachment" class="form-label fw-semibold">Attachment</label>
                        <input type="file" name="attachment" id="attachment" class="form-control @error('attachment') is-invalid @enderror">
                        @error('attachment')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        {{-- @if(isset($task) && $task->getMeta('attachment'))
                        <div class="mt-2">
                            Current File:
                            <a href="{{ asset('storage/' . $task->getMeta('attachment')) }}" target="_blank">
                                {{ basename($task->getMeta('attachment')) }}
                            </a>
                        </div>
                        @endif --}}
                    </div>

                    <!-- Notes -->
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Enter task notes">{{ old('notes', isset($task) ? $task->getMeta('notes') : '') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-12 d-flex justify-content-end">
                        <a href="{{ route('task.index') }}" class="btn btn-sm btn-secondary me-2">Cancel</a>
                        <button type="submit"
                            class="btn btn-sm btn-primary @cannot(isset($task) ? 'edit-task' : 'create-task') disabled @endcannot"
                            @cannot(isset($task) ? 'edit-task' : 'create-task') disabled @endcannot>
                            {{ isset($task) ? 'Update Task' : 'Create Task' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const assignedTo = document.getElementById("assigned_to");
    const brokerWrapper = document.getElementById("broker-wrapper");
    const brokerContainer = document.getElementById("brokers");

    function loadBrokers() {
        brokerContainer.innerHTML = ""; // clear existing
        const selected = assignedTo.options[assignedTo.selectedIndex];
        const brokers = selected.getAttribute("data-brokers");

        if (brokers) {
            const list = JSON.parse(brokers);
            if (list.length > 0) {
                brokerWrapper.style.display = "block";

                // Get previously selected brokers
                const selectedBrokers = @json(old('brokers', isset($task) ? json_decode($task->getMeta('brokers'), true) : []));

                list.forEach(broker => {
                    const checkboxId = "broker_" + broker.id;

                    const div = document.createElement("div");
                    div.className = "form-check";

                    const input = document.createElement("input");
                    input.type = "checkbox";
                    input.name = "brokers[]";
                    input.value = broker.id;
                    input.id = checkboxId;
                    input.className = "form-check-input";
                    if (selectedBrokers.includes(broker.id) || selectedBrokers.includes(broker.id.toString())) {
                        input.checked = true;
                    }

                    const label = document.createElement("label");
                    label.htmlFor = checkboxId;
                    label.className = "form-check-label";
                    label.innerText = broker.name;

                    div.appendChild(input);
                    div.appendChild(label);
                    brokerContainer.appendChild(div);
                });

                return;
            }
        }
        brokerWrapper.style.display = "none";
    }

    // Trigger loadBrokers when select2 changes
    $('#assigned_to').on('change', loadBrokers);
    loadBrokers(); // run on page load for edit mode
});
</script>

@endsection