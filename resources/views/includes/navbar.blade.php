<header class="header_sec after_login">

    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light nav_top header_two">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <a class="navbar-brand" href="index.html"><img src="{{asset('images/logo.png')}}" alt="" /></a>

            <div class="header_search_area ">
                <form>
                    <input type="text" placeholder="Enter keyword" class="search_fields">
                    <select class="select_boxx">
                        <option>Categories</option>
                        <option>Categories One</option>
                        <option>Categories Two</option>
                        <option>Categories Three</option>
                    </select>
                    <input type="submit" value="GO" class="submitt_btnn">
                </form>
            </div>


            <div class="hedBtn">
                <div class="af_log_dv">
                    <a href="#url" id="profidrop">
                        <img src="{{asset('images/userss.png')}}" alt="">
                        <div class="header_log">
                            @php
                                $user = Auth::user(); // default guard
                                $admin = Auth::guard('admin')->user(); // admin guard
                            @endphp

                            <h6>
                                <strong>
                                    Hi,
                                    @if($user)
                                        {{ $user->name }}
                                    @elseif($admin)
                                        {{ $admin->name }}
                                    @else
                                        Guest
                                    @endif
                                </strong>
                                <span><img src="{{asset('images/chevron-down.png')}}" alt=""></span>
                            </h6>
                        </div>
                    </a>
                    <div class="profidropdid" id="profidropdid" style="display: none;">
                        <ul>
                            <li><a href="{{ route('admin.dashboard') }}">Dashboard </a></li>
                            <li><a href="#"> Edit Profile</a></li>
                            <li><a href="#" class="active"> Create Task</a></li>
                            <li><a href="#"> Tasks </a></li>
                            <li><a href="#"> Saved Listings</a></li>
                            <li><a href="#"> Inbox</a></li>
                            <li><a href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <p>Logout</p>
                                </a></li>
                        </ul>
                    </div>

                    <form id="logout-form" action="{{ route('user.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav menu_sec menu_llk">
                    <!--<li class="pptt"><a href="#" class="logginn"><img src="images/login.png" alt=""> Login</a></li>
		             <li class="pptt"><a href="#" class="siggnupp"><img src="images/user.png" alt=""> Sign Up</a></li>-->
                    <li><a href="#" class="postt_add"><img src="{{asset('images/plus-circle.png')}}" alt=""> Post
                            Add</a></li>
                </ul>
            </div>



        </nav>
    </div>
</header>