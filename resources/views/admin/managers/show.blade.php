@include('includes.header')
@include('includes.navbar')
<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">
                @include('includes.sidebar')
                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Manager Details</h2>
                    </div>
                    <div class="dashboard_rights res_dash_boxx">
                        <div class="main_category_boxx">
                            <span><img src="{{ asset('images/mc1.png') }}" alt="" /></span>
                            <div class="informationn">
                                <h3>{{ $manager->name }}</h3>
                                <div class="cat_subcat_sec">
                                    <span><img src="{{ asset('images/at-sign.png') }}" alt="">
                                        {{ $manager->email }}</span>
                                    <span><img src="{{ asset('images/tags.png') }}" alt=""> Phone:
                                        {{ $manager->phone ?? 'N/A' }}</span>
                                </div>
                                <p>Created: {{ $manager->created_at->format('M d, Y') }}</p>
                                <p>Status:
                                    {!! $manager->is_active ? '<span class="text-success">Active</span>' : '<span class="text-danger">Inactive</span>' !!}
                                </p>
                                <!-- Add more fields/info as needed -->
                            </div>
                        </div>
                        <a href="{{ route('admin.managers.index') }}" class="btn btn-secondary mt-3">Back to
                            Managers</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@include('includes.footer')
@include('includes.javascript')
@include('includes.htmlend')