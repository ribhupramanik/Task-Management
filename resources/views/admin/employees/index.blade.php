@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
    <div class="container">
        <div class="breadcrumbs_area cmb">
            <a href="#"><img src="{{ asset('images/home.png') }}" alt=""> <strong>Home </strong></a>
            <a href="#">Employees <img src="{{ asset('images/rrght.png') }}" alt=""></a>
        </div>

        <div class="main_banner_slider">
            <div class="owl-carousel main_banner">
                <div class="item"><img src="{{ asset('images/banner.png') }}" alt=""><span>
                        <h1>Manage <strong>Employees</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner1.png') }}" alt=""><span>
                        <h1>Assign <strong class="blc_clor">Tasks</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner2.png') }}" alt=""><span>
                        <h1>Track <strong>Performance</strong></h1>
                    </span></div>
            </div>
        </div>
    </div>
</section>

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">

                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0"> Employees </h2>
                        <p>View and manage employee accounts.</p>
                    </div>

                    <div class="dashboard_rights">

                        <div class="edit_profile_page border_btm">
                            <div class="login_form_rm">
                                <form method="GET" action="{{ route('admin.employees.index') }}" class="mb-3">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-3">
                                            <div class="form-group">
                                                <input type="text" name="search" class="rm_form_fild bg"
                                                    value="{{ request('search') }}"
                                                    placeholder="Search by name, email, phone">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <div class="">
                                                <button class="submit_rm for_save_changes" type="submit">Search</button>
                                            </div>
                                        </div>
                                </form>
                                <div class="col-lg-2 col-md-3">
                                    <div class="form-group">
                                        <a href="{{ route('admin.employees.create') }}" class="btn btn-success mb-3">+
                                            Add Employee</a>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-3">
                                    <div class="form-group">
                                        @if(auth()->guard('admin')->user()->role === 'admin')
                                            <a href="{{ route('admin.employees.export', ['search' => request('search')]) }}"
                                                class="btn btn-info ml-2">Export to Excel</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>



                        @foreach($employees as $employee)
                            <div class="main_category_boxx">
                                <span><a href="#"><img src="{{ asset('images/mc1.png') }}" alt="" /></a></span>

                                <div class="informationn">
                                    <a href="#">{{ $employee->name }}</a>
                                    <div class="cat_subcat_sec">
                                        <span><img src="{{ asset('images/at-sign.png') }}" alt="">
                                            {{ $employee->email }}</span>
                                        <span><img src="{{ asset('images/tags.png') }}" alt=""> Phone:
                                            {{ $employee->phone ?? 'N/A' }}</span>
                                    </div>
                                    <p>Created: {{ $employee->created_at->format('M d, Y') }}</p>
                                </div>

                                <div class="price_area for_sdasbord_nna">
                                    <a href="{{ route('admin.employees.show', $employee->id) }}" class="employee-view-link">
                                        <img src="{{ asset('images/eye.png') }}" alt=""> View
                                    </a>

                                    <a href="javascript:void(0);" class="employee-delete-btn" data-id="{{ $employee->id }}"
                                        data-url="{{ route('admin.employees.destroy', $employee->id) }}">
                                        <img src="{{ asset('images/icon07.png') }}" alt=""> Delete
                                    </a>

                                    @if(auth()->guard('admin')->user()->role === 'admin')
                                        <a href="javascript:void(0);"
                                            class="manager-update-status-link toggle-status-btn {{ $employee->is_active ? 'btn-success' : 'btn-secondary' }}"
                                            data-id="{{ $employee->id }}"
                                            data-status="{{ $employee->is_active ? 'active' : 'inactive' }}"
                                            data-url="{{ route('admin.employees.toggleStatus', $employee->id) }}">
                                            {{ $employee->is_active ? 'Active' : 'Inactive' }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @if($employees->isEmpty())
                            <p class="text-center">No employees found.</p>
                        @endif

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
        $('.employee-delete-btn').click(function () {
            const deleteUrl = $(this).data('url');
            const employeeBox = $(this).closest('.main_category_boxx');

            Swal.fire({
                title: 'Are you sure?',
                text: "This employee will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: deleteUrl,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function () {
                            Swal.fire('Deleted!', 'Employee has been deleted.', 'success');
                            employeeBox.fadeOut(300, function () {
                                $(this).remove();
                            });
                        },
                        error: function () {
                            Swal.fire('Error!', 'Something went wrong while deleting.', 'error');
                        }
                    });
                }
            });
        });

        $('.toggle-status-btn').click(function (e) {
            e.preventDefault();
            const btn = $(this);
            const url = btn.data('url');
            const currentStatus = btn.data('status');
            const newStatus = (currentStatus === 'active') ? 'deactivate' : 'activate';

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to ${newStatus} this employee.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Yes, ${newStatus} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            _method: "PUT",
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            Swal.fire('Success!', `Employee has been ${newStatus === 'deactivate' ? 'deactivated' : 'activated'}.`, 'success');
                            if (currentStatus === 'active') {
                                btn.removeClass('btn-success').addClass('btn-secondary')
                                    .text('Inactive').data('status', 'inactive');
                            } else {
                                btn.removeClass('btn-secondary').addClass('btn-success')
                                    .text('Active').data('status', 'active');
                            }
                        },
                        error: function () {
                            Swal.fire('Error!', 'Could not toggle status. Please try again.', 'error');
                        }
                    });
                }
            });
        });


    });
</script>

@include('includes.htmlend')