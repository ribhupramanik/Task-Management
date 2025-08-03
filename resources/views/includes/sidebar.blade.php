<div class="col-lg-3 col-sm-12 p-0">
    <div class="dashboard_lefts sticky_new">

        <div class="dash_left_list">
            <ul>
                <li>
                    @php
                        $adminUser = auth()->guard('admin')->check() ? auth()->guard('admin')->user() : null;
                        $webUser = auth()->check() ? auth()->user() : null;
                        $dashboardRoute = '';

                        if ($adminUser) {
                            $dashboardRoute = route('admin.dashboard');
                        } elseif ($webUser && $webUser->role === 'manager') {
                            $dashboardRoute = route('manager.dashboard');
                        } elseif ($webUser && $webUser->role === 'employee') {
                            $dashboardRoute = route('employee.dashboard');
                        }
                    @endphp
                    @if($dashboardRoute)
                        <a href="{{ $dashboardRoute }}">
                            <em><img src="{{ asset('images/pie-chart.png') }}" alt=""></em>
                            <p>Dashboard</p>
                        </a>
                    @endif
                </li>

                @php
                    $adminUser = auth()->guard('admin')->check() ? auth()->guard('admin')->user() : null;
                    $permissions = $adminUser ? json_decode($adminUser->permissions ?? '[]', true) : [];
                @endphp

                @if($adminUser && ($adminUser->role === 'admin' || ($adminUser->role === 'subadmin' && in_array('manage_managers', $permissions))))
                    <li>
                        <a href="{{ route('admin.managers.index') }}">
                            <em><img src="{{ asset('images/users.png') }}" alt=""></em>
                            <p>Manage Managers</p>
                        </a>
                    </li>


                @endif

                @if($adminUser && ($adminUser->role === 'admin' || ($adminUser->role === 'subadmin' && in_array('manage_managers', $permissions))))
                    <li>
                        <a href="{{ route('admin.employees.index') }}">
                            <em><img src="{{ asset('images/users.png') }}" alt=""></em>
                            <p>Manage Employees</p>
                        </a>
                    </li>
                @endif

                @if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->role === 'admin')
                    <!-- Only Admin can see these -->
                    <li>
                        <a href="{{ route('admin.subadmins.index') }}">
                            <em><img src="{{ asset('images/users.png') }}" alt=""></em>
                            <p>Manage Subadmins</p>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.leaderboard.employees') }}">
                            <em><img src="{{ asset('images/trending-up.png') }}" alt=""></em>
                            <p>Employees Leaderboard</p>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.leaderboard.managers') }}">
                            <em><img src="{{ asset('images/trending-up.png') }}" alt=""></em>
                            <p>Managers Leaderboard</p>
                        </a>
                    </li>


                @else
                    {{-- Only show Edit Profile for Managers and Employees --}}
                    @if(auth()->check() && in_array(auth()->user()->role, ['manager', 'employee']))
                            <li>
                                <a href="{{ auth()->user()->role === 'manager'
                        ? route('manager.profile.edit')
                        : route('employee.profile.edit') }}">
                                    <em><img src="{{ asset('images/edit-3.png') }}" alt=""></em>
                                    <p>Edit Profile</p>
                                </a>
                            </li>
                    @endif
                @endif
                @if(auth()->guard('admin')->check())
                    {{-- Do not show anything --}}
                @elseif(auth()->check() && auth()->user()->role === 'manager')
                    <li>
                        <a href="{{ route('tasks.create') }}">
                            <em><img src="{{ asset('images/plus-circle1.png') }}" alt=""></em>
                            <p>Create Tasks</p>
                        </a>
                    </li>
                @endif
                {{-- Show "Tasks" menu to Super Admins, Managers, and Subadmins with manage_tasks permission --}}
                @php
                    $isSuperAdmin = auth()->guard('admin')->check() && auth()->guard('admin')->user()?->role === 'admin';
                    $isSubadmin = auth()->guard('admin')->check() && auth()->guard('admin')->user()?->role === 'subadmin';
                    $subadminPermissions = $isSubadmin ? json_decode(auth()->guard('admin')->user()->permissions ?? '[]', true) : [];
                    $isSubadminWithPermission = $isSubadmin && in_array('manage_tasks', $subadminPermissions);

                    $isEmployee = auth()->check() && auth()->user()?->role === 'employee';
                    $isManager = auth()->check() && auth()->user()?->role === 'manager';
                @endphp

                {{-- Tasks navigation --}}
                @if($isSuperAdmin || $isSubadminWithPermission)
                    <li>
                        <a href="{{ route('tasks.index.admin') }}">
                            <em><img src="{{ asset('images/plus-circle1.png') }}" alt=""></em>
                            <p>Tasks</p>
                        </a>
                    </li>
                @endif

                @if($isManager)
                    <li>
                        <a href="{{ route('tasks.index') }}">
                            <em><img src="{{ asset('images/plus-circle1.png') }}" alt=""></em>
                            <p>Tasks</p>
                        </a>
                    </li>
                @endif

                @if($isEmployee)
                    <li>
                        <a href="{{ route('tasks.my') }}">
                            <em><img src="{{ asset('images/plus-circle1.png') }}" alt=""></em>
                            <p>Tasks</p>
                        </a>
                    </li>
                @endif

                <li>
                    <a href="saved_listings.html"><em><img src="{{asset('images/heart.png')}}" alt=""></em>
                        <p> Saved Listings</p>
                    </a>
                </li>
                <li>
                    <a href="inbox.html"><em><img src="{{asset('images/message-square.png')}}" alt=""></em>
                        <p> Inbox</p>
                    </a>
                </li>
                <li class="log_dash">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <em><img src="{{ asset('images/power.png') }}" alt=""></em>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </div>
        <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</div>