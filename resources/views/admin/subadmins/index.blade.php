@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
    <div class="container">
        <div class="breadcrumbs_area cmb">
            <a href="#"><img src="{{ asset('images/home.png') }}" alt=""> <strong>Home </strong></a>
            <a href="#">Subadmins <img src="{{ asset('images/rrght.png') }}" alt=""></a>
        </div>

        <div class="main_banner_slider">
            <div class="owl-carousel main_banner">
                <div class="item"><img src="{{ asset('images/banner.png') }}" alt=""><span>
                        <h1>Manage <strong>Subadmins</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner1.png') }}" alt=""><span>
                        <h1>Control <strong class="blc_clor">Permissions</strong></h1>
                    </span></div>
                <div class="item"><img src="{{ asset('images/banner2.png') }}" alt=""><span>
                        <h1>Secure <strong>Access</strong></h1>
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
                        <h2 class="das_headingds mt-0"> Subadmins </h2>
                        <p>View and manage subadmin accounts and their permissions.</p>
                    </div>

                    <div class="dashboard_rights">

                        <a href="{{ route('admin.subadmins.create') }}" class="btn btn-success mb-3">+ Add Subadmin</a>

                        @foreach($subadmins as $subadmin)
                            <div class="main_category_boxx">
                                <span><a href="#"><img src="{{ asset('images/mc1.png') }}" alt="" /></a></span>

                                <div class="informationn">
                                    <a href="#">{{ $subadmin->name }}</a>
                                    <div class="cat_subcat_sec">
                                        <span><img src="{{ asset('images/at-sign.png') }}" alt="">
                                            {{ $subadmin->email }}</span>
                                        <span><img src="{{ asset('images/tags.png') }}" alt=""> Permissions:
                                            {{ implode(', ', json_decode($subadmin->permissions ?? '[]')) ?: 'None' }}
                                        </span>
                                    </div>
                                    <p>Created: {{ $subadmin->created_at->format('M d, Y') }}</p>
                                </div>

                                <div class="price_area for_sdasbord_nna">
                                    <a href="{{ route('admin.subadmins.edit', $subadmin->id) }}"
                                        class="manager-update-status-link">
                                        <img src="{{ asset('images/icon06.png') }}" alt="">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>

                                    <a href="javascript:void(0);" class="manager-update-status-link delete-subadmin-btn"
                                        data-id="{{ $subadmin->id }}"
                                        data-url="{{ route('admin.subadmins.destroy', $subadmin->id) }}">
                                        <img src="{{ asset('images/icon07.png') }}" alt=""> Delete
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        @if($subadmins->isEmpty())
                            <p class="text-center">No subadmins found.</p>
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
        $('.delete-subadmin-btn').click(function () {
            const deleteUrl = $(this).data('url');
            const subadminBox = $(this).closest('.main_category_boxx');

            Swal.fire({
                title: 'Are you sure?',
                text: "This subadmin will be permanently deleted.",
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
                            Swal.fire('Deleted!', 'Subadmin has been deleted.', 'success');
                            subadminBox.fadeOut(300, function () {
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
    });
</script>



@include('includes.htmlend')