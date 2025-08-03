@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
    <div class="container">
        <div class="breadcrumbs_area cmb">
            <a href="#"><img src="{{ asset('images/home.png') }}" alt=""> <strong>Home </strong></a>
            <a href="#">Managers <img src="{{ asset('images/rrght.png') }}" alt=""></a>
        </div>

        <div class="main_banner_slider">
            <div class="owl-carousel main_banner">
                <div class="item"><img src="{{ asset('images/banner.png') }}" alt=""><span>
                        <h1>Manage <strong>Managers</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner1.png') }}" alt=""><span>
                        <h1>Assign <strong class="blc_clor">Tasks</strong></h1>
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

                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0"> Managers </h2>
                        <p>View and manage manager accounts.</p>
                    </div>

                    <div class="dashboard_rights">

                        <div class="edit_profile_page border_btm">
                            <div class="login_form_rm">
                                <form method="GET" action="{{ route('admin.managers.index') }}" class="mb-3">
                                    <div class="row">

                                        <div class="col-lg-4 col-md-3">
                                            <div class="form-group">
                                                <input type="text" name="search" value="{{ request('search') }}"
                                                    class="rm_form_fild bg"
                                                    placeholder="Search managers by name, email, or phone">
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
                                        <a href="{{ route('admin.managers.create') }}" class="btn btn-success mb-3">+
                                            Add
                                            Manager</a>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3">
                                    <div class="form-group">
                                        @if(auth()->guard('admin')->user()->role === 'admin')
                                            <a href="{{ route('admin.managers.export', ['search' => request('search')]) }}"
                                                class="btn btn-info mb-3 ml-2">Export to
                                                Excel</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    

                    @foreach($managers as $manager)
                        <div class="main_category_boxx">
                            <span><a href="#"><img src="{{ asset('images/mc1.png') }}" alt="" /></a></span>

                            <div class="informationn">
                                <a href="#">{{ $manager->name }}</a>
                                <div class="cat_subcat_sec">
                                    <span><img src="{{ asset('images/at-sign.png') }}" alt="">
                                        {{ $manager->email }}</span>
                                    <span><img src="{{ asset('images/tags.png') }}" alt=""> Phone:
                                        {{ $manager->phone ?? 'N/A' }}</span>
                                </div>
                                <p>Created: {{ $manager->created_at->format('M d, Y') }}</p>
                            </div>

                            <div class="price_area for_sdasbord_nna d-flex align-items-center gap-2">
                               <a href="{{ route('admin.managers.show', $manager->id) }}"
                                        class="manager-view-link">
                                        <img src="{{ asset('images/eye.png') }}" alt=""> View
                                    </a>

                                <a href="javascript:void(0);" class="manager-update-status-link delete-manager-btn"
                                    data-id="{{ $manager->id }}"
                                    data-url="{{ route('admin.managers.destroy', $manager->id) }}">
                                    <img src="{{ asset('images/icon07.png') }}" alt=""> Delete
                                </a>

                                {{-- Active / Inactive toggle --}}
                                @php
                                    $active = $manager->is_active ? true : false;
                                @endphp

                                @if(auth()->guard('admin')->user()->role === 'admin')
                                    <a href="javascript:void(0);"
                                        class="manager-update-status-link toggle-status-btn {{ $active ? 'btn-success' : 'btn-secondary' }}"
                                        data-id="{{ $manager->id }}" data-status="{{ $active ? 'active' : 'inactive' }}"
                                        data-url="{{ route('admin.managers.toggleStatus', $manager->id) }}">
                                        {{ $active ? 'Active' : 'Inactive' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    @if($managers->isEmpty())
                        <p class="text-center">No managers found.</p>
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
        $('.delete-manager-btn').click(function () {
            const deleteUrl = $(this).data('url');
            const managerBox = $(this).closest('.main_category_boxx');

            Swal.fire({
                title: 'Are you sure?',
                text: "This manager will be permanently deleted.",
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
                            Swal.fire('Deleted!', 'Manager has been deleted.', 'success');
                            managerBox.fadeOut(300, function () {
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
            const currentStatus = btn.data('status'); // 'active' or 'inactive'
            const newStatus = (currentStatus === 'active') ? 'deactivate' : 'activate';

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to ${newStatus} this manager.`,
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
                            Swal.fire(
                                'Success!',
                                `Manager has been ${newStatus === 'deactivate' ? 'deactivated' : 'activated'}.`,
                                'success'
                            );
                            // Toggle style, text, data-status
                            if (currentStatus === 'active') {
                                btn.removeClass('btn-success')
                                    .addClass('btn-secondary')
                                    .text('Inactive')
                                    .data('status', 'inactive');
                            } else {
                                btn.removeClass('btn-secondary')
                                    .addClass('btn-success')
                                    .text('Active')
                                    .data('status', 'active');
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