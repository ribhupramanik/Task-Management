@include('includes.header')

<div class="tob_header">
    <div class="container">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png')}}" alt="" /></a>
        <div class="header_dropdown_area">
            <a href="#" class="dropdown_downn">
                <img src="{{ asset('images/my_location.png')}}" alt="" /> Fairbanks, Alaska 340
                <em><img src="{{ asset('images/chevron-down-1.png') }}" alt="" /></em>
            </a>
            <div class="dropdown_menu">
                <a href="#">Fairbanks, Alaska 340</a>
                <a href="#">Option-1 </a>
                <a href="#">Option-2</a>
            </div>
        </div>
    </div>
</div>

<header class="header_sec">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light nav_top header_two">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>

            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="" /></a>

            <div class="header_search_area">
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

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav menu_sec menu_llk">
                    <li class="pptt"><a href="{{ route('user.login') }}" class="logginn"><img
                                src="{{ asset('images/login.png') }}" alt=""> Login</a></li>
                    <li class="pptt"><a href="{{ route('user.register') }}" class="siggnupp"><img
                                src="{{ asset('images/user.png') }}" alt=""> Sign Up</a></li>
                    <li><a href="#" class="postt_add"><img src="{{ asset('images/plus-circle.png') }}" alt=""> Post
                            Add</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<section class="login_area">
    <div class="container">
        <div class="cnst-form login_rm02">

            <div class="section-title">
                <h2>Login</h2>
                <p>Please enter your login info to continue</p>
            </div>

            @if(session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif
            @if(session('error'))
                <p style="color: red;">{{ session('error') }}</p>
            @endif
            @if($errors->any())
                <p style="color: red;">{{ $errors->first() }}</p>
            @endif

            <div class="login_form_rm">
                <form id="user-login-form" method="POST" action="{{ route('user.login.submit') }}">
                    @csrf
                    <div class="row">

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Email address</label>
                                <input type="email" name="email" class="rm_form_fild bg" placeholder="Enter here"
                                    required>
                                <span><img src="{{ asset('images/at-sign.png') }}" alt=""></span>
                                <em><img src="{{ asset('images/select_bbg.png') }}" alt=""></em>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="rm_form_fild" name="password" id="password"
                                    placeholder="Enter here" required>
                                <i class="fa fa-eye-slash" aria-hidden="true" id="togglePassword"></i>
                                <em><img src="{{ asset('images/select_bbg.png') }}" alt=""></em>
                            </div>
                        </div>

                        <div class="col-lg-12 mtb">
                            <div class="rmm01 mm01">
                                <div class="checkbox-group">
                                    <input type="checkbox" id="checkiz">
                                    <label for="checkiz">
                                        <span class="check"></span>
                                        <span class="box"></span>
                                        Remember me
                                    </label>
                                </div>
                            </div>
                            <div class="rmm02">
                                <a href="{{ route('user.forgot') }}">Forgot Password?</a>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <button type="submit" class="submit_rm">Login</button>
                        </div>

                        <div class="col-lg-12 donnt_account">
                            <p>Don't have an Account? <a href="{{ route('user.register') }}">Signup Now!</a></p>
                        </div>

                        <div class="col-lg-12 donnt_account">
                            <p><a href="{{ route('admin.login') }}">Admin Login</a></p>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
    $(document).ready(function () {
        $('#user-login-form').validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 6
                }
            },
            messages: {
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address"
                },
                password: {
                    required: "Please enter your password",
                    minlength: "Password must be at least 6 characters"
                }
            },
            errorElement: 'div',
            errorClass: 'text-danger',
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>


@include('includes.htmlend')