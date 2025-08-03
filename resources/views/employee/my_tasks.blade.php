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

                {{-- Sidebar --}}
                @include('includes.sidebar')

                {{-- Main Content --}}
                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0"> My Tasks </h2>
                        <p>View and manage all your created tasks here.</p>
                    </div>

                    <div class="dashboard_rights">

                        <!-- Filter Section -->
                        <div class="edit_profile_page border_btm">
                            <div class="login_form_rm">
                                <form id="filterForm" class="">
                                    <div class="row">

                                        <div class="col-lg-3 col-md-3">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" class="rm_form_fild bg create_select">
                                                    <option value="">All</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="done">Done</option>
                                                    <option value="rejected">Rejected</option>
                                                    <option value="completed">Completed</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <div class="form-group pos_rela">
                                                <label>Search by Title</label>
                                                <input type="text" name="search" class="rm_form_fild bg"
                                                    placeholder="Search task title...">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <div class="Filter_btn">
                                                <button type="submit" class="submit_rm for_save_changes">Apply
                                                    Filter</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    {{-- Task Listing --}}
                    <div id="task-list">
                        @include('partials.my_task_list', ['tasks' => $tasks])
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        // AJAX Filter/Search
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('tasks.my') }}",
                type: "GET",
                data: $(this).serialize(),
                success: function (response) {
                    $('#task-list').html(response);
                }
            });
        });

        // AJAX Pagination
        $(document).on('click', '#task-list .pagination a', function (e) {
            e.preventDefault();
            let url = $(this).attr('href');
            $.ajax({
                url: url,
                type: "GET",
                data: $('#filterForm').serialize(), // maintain current filters
                success: function (response) {
                    $('#task-list').html(response);
                }
            });
        });

        // AJAX Comment Submission
        $(document).on('click', '.submit-comment', function () {
            var taskId = $(this).data('task-id');
            var comment = $(`textarea[data-task-id="${taskId}"]`).val();
            if (comment.trim() === '') return;

            $.ajax({
                url: "{{ route('comments.store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    task_id: taskId,
                    comment: comment
                },
                success: function (response) {
                    $(`#comments-${taskId}`).prepend(`
                    <div class="border p-1 mb-1"><strong>${response.user}:</strong> ${response.comment}</div>
                `);
                    $(`textarea[data-task-id="${taskId}"]`).val('');
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('.update-status-link').on('click', function () {
            const taskId = $(this).data('task-id');
            const status = $(this).data('status');

            Swal.fire({
                title: 'Are you sure?',
                text: `You want to mark this task as "${status}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, do it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/tasks/${taskId}/update-status`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            status: status
                        },
                        success: function (response) {
                            Swal.fire('Success!', response.message, 'success');
                            // Update UI
                            $(`#task-status-${taskId}`).text(status.charAt(0).toUpperCase() + status.slice(1));
                            $(`.update-status-link[data-task-id="${taskId}"]`).remove(); // Hide action links
                        },
                        error: function (xhr) {
                            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>


@include('includes.htmlend')