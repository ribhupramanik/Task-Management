@include('includes.header')
@include('includes.navbar')

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">
                @include('includes.sidebar')
                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Employee Details</h2>
                    </div>
                    <div class="dashboard_rights res_dash_boxx">
                        <div class="main_category_boxx">
                            <span><img src="{{ asset('images/mc1.png') }}" alt="" /></span>
                            <div class="informationn">
                                <h3>{{ $employee->name }}</h3>
                                <div class="cat_subcat_sec">
                                    <span><img src="{{ asset('images/at-sign.png') }}" alt="">
                                        {{ $employee->email }}</span>
                                    <span><img src="{{ asset('images/tags.png') }}" alt=""> Phone:
                                        {{ $employee->phone ?? 'N/A' }}</span>
                                </div>
                                <p>Created: {{ $employee->created_at->format('M d, Y') }}</p>
                                <p>Status:
                                    {!! $employee->is_active ? '<span class="text-success">Active</span>' : '<span class="text-danger">Inactive</span>' !!}
                                </p>
                                <!-- Add more fields or related info as desired -->
                            </div>
                        </div>
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary mt-3">Back to
                            Employees</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')
@include('includes.htmlend')