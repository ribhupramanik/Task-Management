@include('includes.header')
@include('includes.navbar')

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">

                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12 ">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Edit Task</h2>
                        <p>Update the task details</p>
                    </div>

                    <div class="dashboard_rights res_dash_boxx">
                        <div class="cnst-form login_rm02 edit_profile_page">
                            <div class="login_form_rm">
                                <form method="POST" action="{{ route('tasks.update', $task->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        {{-- Title --}}
                                        <div class="col-lg-9 col-md-12">
                                            <div class="form-group">
                                                <label>Task Title</label>
                                                <input type="text" name="title" class="rm_form_fild bg"
                                                    value="{{ old('title', $task->title) }}" required>
                                                @error('title') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Description --}}
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <label>Task Description</label>
                                                <textarea name="description" class="rm_form_fild bg create_text_area"
                                                    required>{{ old('description', $task->description) }}</textarea>
                                                @error('description') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Priority --}}
                                        <div class="col-lg-4 col-md-4">
                                            <div class="form-group">
                                                <label>Priority</label>
                                                <select class="rm_form_fild bg create_select" name="priority" required>
                                                    <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>
                                                        Low</option>
                                                    <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                                                    <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
                                                </select>
                                                @error('priority') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Due Date --}}
                                        <div class="col-lg-4 col-md-4">
                                            <div class="form-group">
                                                <label>Due Date</label>
                                                <input type="date" name="due_date" class="rm_form_fild bg"
                                                    value="{{ old('due_date') }}"
                                                    required>
                                                @error('due_date') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Assigned To --}}
                                        <div class="col-lg-4 col-md-4">
                                            <div class="form-group">
                                                <label>Assign To</label>
                                                <select class="rm_form_fild bg create_select" name="assigned_to"
                                                    required>
                                                    @foreach($employees as $employee)
                                                        <option value="{{ $employee->id }}" {{ $employee->id == $task->assigned_to ? 'selected' : '' }}>
                                                            {{ $employee->name }} ({{ $employee->email }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('assigned_to') <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Submit --}}
                                        <div class="col-lg-12">
                                            <div class="for_save_changes_tob">
                                                <button type="submit" class="submit_rm for_save_changes">Update
                                                    Task</button>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> {{-- col-lg-9 --}}

            </div>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')
@include('includes.htmlend')