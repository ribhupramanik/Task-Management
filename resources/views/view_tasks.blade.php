@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
    <div class="container">
        <div class="breadcrumbs_area cmb">
            <a href="#"><img src="{{ asset('images/home.png') }}" alt=""> <strong>Home </strong> </a>
            <a href="#">My Tasks <img src="{{ asset('images/rrght.png') }}" alt=""></a>
        </div>

        <div class="main_banner_slider">
            <div class="owl-carousel main_banner">
                <div class="item"><img src="{{ asset('images/banner.png') }}" alt=""><span>
                        <h1>Tasks <strong>Overview</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner1.png') }}" alt=""><span>
                        <h1>Manage <strong class="blc_clor">Your Tasks</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner2.png') }}" alt=""><span>
                        <h1>Monitor <strong>Progress</strong></h1>
                    </span></div>
            </div>
        </div>
    </div>
</section>

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">

                <!-- Left Sidebar -->
                @include('includes.sidebar')

                <!-- Right Content -->
                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0"> My Tasks </h2>
                        <p>View and manage all your created tasks here.</p>
                    </div>

                    <div class="dashboard_rights">

                        @php
                            $isAdmin = auth()->guard('admin')->check() && in_array(auth()->guard('admin')->user()->role, ['admin', 'subadmin']);
                            $isManagerOrEmployee = auth()->check() && in_array(auth()->user()->role, ['manager', 'employee']);
                        @endphp


                        {{-- Filter section (if you wish to use it later) --}}
                        {{--
                        <div class="edit_profile_page border_btm">
                            <form class="login_form_rm">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <label>Status</label>
                                        <select class="rm_form_fild bg create_select">
                                            <option value="">All</option>
                                            <option value="pending">Pending</option>
                                            <option value="done">Done</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-3">
                                        <label>From Date</label>
                                        <input type="date" class="rm_form_fild bg">
                                    </div>
                                    <div class="col-lg-3">
                                        <label>To Date</label>
                                        <input type="date" class="rm_form_fild bg">
                                    </div>
                                    <div class="col-lg-3">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="submit_rm for_save_changes">Apply Filter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        --}}

                        {{-- Task Listing --}}
                        @forelse ($tasks as $task)
                            <div class="main_category_boxx">
                                <span><a href="#"><img src="{{ asset('images/mc1.png') }}" alt="" /></a></span>

                                <div class="informationn">
                                    <a href="#">{{ $task->title }}</a>
                                    <div class="cat_subcat_sec">
                                        <span><img src="{{ asset('images/tags.png') }}" alt=""> Priority:
                                            {{ ucfirst($task->priority) }}</span>
                                        <span><img src="{{ asset('images/locationn.png') }}" alt=""> Assigned To:
                                            {{ $task->assignedTo->name ?? 'Unassigned' }}</span>
                                        <span><img src="{{ asset('images/user.png') }}" alt=""> Assigned By:
                                            {{ $task->creator->name ?? 'N/A' }}</span>
                                    </div>
                                    @if($task->updatedBy)
                                        <p>Last updated by: {{ $task->updatedBy->name }}</p>
                                    @endif
                                    <p>{{ Str::limit($task->description, 200) }}</p>

                                    <div class="comment-section mt-2" id="comments-section-{{ $task->id }}">
                                        <h6>Comments:</h6>

                                        {{-- Existing Comments --}}
                                        <div class="task-comments mb-2" id="comments-{{ $task->id }}">
                                            @foreach ($task->comments as $comment)
                                                <div class="border p-1 mb-1">
                                                    <strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}
                                                    <br>
                                                    <small class="text-muted" style="font-size: 12px;">
                                                        {{ $comment->created_at->format('g:i A, l') }}
                                                    </small>
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- Add Comment Form --}}
                                        <div class="add-comment mb-3">
                                            <textarea class="form-control comment-input" id="comment-input-{{ $task->id }}"
                                                placeholder="Write a comment..."></textarea>
                                            <button class="submit-comment mt-1 btn btn-sm btn-success add-comment-btn"
                                                data-task-id="{{ $task->id }}">Post</button>
                                        </div>
                                    </div>

                                </div>

                                <div class="price_area for_sdasbord_nna ">
                                    <p>Status: <span id="task-status-{{ $task->id }}">{{ ucfirst($task->status) }}</span>
                                    </p>

                                    @if($task->status === 'done')
                                        <a href="javascript:void(0)" class="manager-update-status-link"
                                            data-task-id="{{ $task->id }}" data-status="completed" title="Mark as Completed">
                                            <img src="{{ asset('images/icon06.png') }}" alt="Mark Completed"> Mark as Completed
                                        </a>

                                        <a href="javascript:void(0)" class="manager-update-status-link"
                                            data-task-id="{{ $task->id }}" data-status="not_completed"
                                            title="Mark as Not Completed">
                                            <img src="{{ asset('images/remove.png') }}" alt="Mark Completed">
                                            Not Completed
                                        </a>
                                    @endif

                                    @if($isManagerOrEmployee)
                                        @if($task->status !== 'completed')
                                            <a href="{{ route('tasks.edit', $task->id) }}" class="manager-update-status-link">
                                                <img src="{{ asset('images/icon06.png') }}" alt="">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                        @endif
                                        <a href="javascript:void(0)" class="delete-task-link" data-task-id="{{ $task->id }}">
                                            <img src="{{ asset('images/icon07.png') }}" alt=""> Delete
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center">No tasks found.</p>
                        @endforelse

                        {{-- Pagination --}}
                        <div class="paginationsec mt-4">
                            {{ $tasks->links('pagination::bootstrap-4') }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


@include('includes.footer')
@include('includes.javascript')

<!-- SweetAlert2 CSS (optional but recommended for styling) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });
    $(document).ready(function () {
        // Update status via AJAX for manager
        $('.manager-update-status-link').click(function () {
            const taskId = $(this).data('task-id');
            const status = $(this).data('status');

            $.ajax({
                url: "{{ url('tasks') }}/" + taskId + "/verify",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: status
                },
                success: function (response) {
                    $('#task-status-' + taskId).text(status.charAt(0).toUpperCase() + status.slice(1));
                    Swal.fire('Success', 'Status updated successfully!', 'success');
                },
                error: function (xhr) {
                    Swal.fire('Error', 'Could not update status', 'error');
                }
            });
        });

        // Delete task via AJAX
        $('.delete-task-link').click(function () {
            const taskId = $(this).data('task-id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this task!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('tasks') }}/" + taskId,
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            _method: "DELETE"
                        },
                        success: function () {
                            Swal.fire('Deleted!', 'Task has been deleted.', 'success')
                                .then(() => location.reload());
                        },
                        error: function () {
                            Swal.fire('Error', 'Task could not be deleted.', 'error');
                        }
                    });
                }
            });
        });
    });

</script>

<script>
    $(document).ready(function () {
        // Submit comment via AJAX
        $('.add-comment-btn').click(function () {
            const taskId = $(this).data('task-id');
            const commentText = $('#comment-input-' + taskId).val();

            if (commentText.trim() === '') {
                return Swal.fire('Error', 'Comment cannot be empty.', 'error');
            }

            $.ajax({
                url: "{{ route('comments.store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    task_id: taskId,
                    comment: commentText
                },
                success: function (response) {
                    // Append new comment to comments section
                    const commentHtml = `
                    <div class="border p-1 mb-1">
                        <strong>${response.user}:</strong> ${response.comment}
                        <br>
                        <small class="text-muted" style="font-size: 12px;">
                            ${response.created_at ? response.created_at : (new Date()).toLocaleString()}
                        </small>
                    </div>
                `;
                    $('#comments-' + taskId).append(commentHtml);
                    $('#comment-input-' + taskId).val('');
                },
                error: function () {
                    Swal.fire('Error', 'Failed to add comment.', 'error');
                }
            });
        });
    });


</script>


@include('includes.htmlend')