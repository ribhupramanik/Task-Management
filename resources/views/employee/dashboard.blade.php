@include('includes.header')
@include('includes.navbar')

<section class="dashboard_sections">
<div class="container">
    <div class="dashboard_contents">
        <div class="row">
            @include('includes.sidebar')
            <div class="col-lg-9 col-sm-12">
                <div class="profile_progress">
                    <h2 class="das_headingds">Employee Dashboard</h2>
                </div>
                <div class="dashboard_rights res_dash_boxx">
                    <div class="bord_infoo">
                        <h3>
                            <img src="{{ asset('images/icon01.png') }}">
                            Hi, {{ auth()->user()->name ?? 'Employee' }}, welcome!
                        </h3>
                        <p>Here are your current task statistics:</p>
                    </div>
                    <div class="row mt-4">
                        <div class="col-sm-6 col-md-3">
                            <div class="dashboxitm">
                                <img src="{{ asset('images/icon02.png') }}" alt="">
                                <div class="stats_bxo">
                                    <h6>Total Assigned</h6>
                                    <span>{{ $totalAssigned }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="dashboxitm">
                                <img src="{{ asset('images/icon02.png') }}" alt="">
                                <div class="stats_bxo">
                                    <h6>Pending</h6>
                                    <span>{{ $totalPending }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="dashboxitm">
                                <img src="{{ asset('images/icon03.png') }}" alt="">
                                <div class="stats_bxo">
                                    <h6>In Progress</h6>
                                    <span>{{ $totalInProgress }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="dashboxitm">
                                <img src="{{ asset('images/icon04.png') }}" alt="">
                                <div class="stats_bxo">
                                    <h6>Completed</h6>
                                    <span>{{ $totalCompleted }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Add more info as needed -->
                </div>
            </div>
        </div>
    </div>
</div>
</section>

@include('includes.footer')
@include('includes.javascript')
@include('includes.htmlend')
