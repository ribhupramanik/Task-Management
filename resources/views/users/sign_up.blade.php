@include('includes.header')

<div class="tob_header">
    <div class="container">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="" /></a>
        <div class="header_dropdown_area">
            <a href="#" class="dropdown_downn"><img src="{{ asset('images/my_location.png') }}" alt="" /> Fairbanks, Alaska 340 <em><img src="{{ asset('images/chevron-down-1.png') }}" alt="" /></em></a>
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
                    <li class="pptt"><a href="{{ route('user.login') }}" class="logginn"><img src="{{ asset('images/login.png') }}" alt=""> Login</a></li>
                    <li class="pptt"><a href="{{ route('user.register') }}" class="siggnupp"><img src="{{ asset('images/user.png') }}" alt=""> Sign Up</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<section class="login_area">
    <div class="container">
        <div class="cnst-form login_rm02">

            <div class="section-title">
                <h2>Signup</h2>
                <p>Please fill the form to register</p>
            </div>

            @if($errors->any())
                <p style="color:red;">{{ $errors->first() }}</p>
            @endif

            <div class="login_form_rm">
                <form method="POST" action="{{ route('user.register.submit') }}" id="register-form">
                    @csrf
                    <div class="row">

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="name" class="rm_form_fild bg" placeholder="Enter full name" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="rm_form_fild bg" placeholder="Enter phone number" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="rm_form_fild bg" placeholder="Enter email" required>
                            </div>
                        </div>

                        <div class="col-lg-6 pcm_right">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="rm_form_fild" name="password" id="password" placeholder="Enter password" required>
                            </div>
                        </div>

                        <div class="col-lg-6 pcm_left">
                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" class="rm_form_fild" name="password_confirmation" id="password_confirmation" placeholder="Confirm password" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Select Role</label>
                                <select name="role" class="rm_form_fild" required>
                                    <option value="">--Select Role--</option>
                                    <option value="manager">Manager</option>
                                    <option value="employee">Employee</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <button type="submit" class="submit_rm">Signup</button>
                        </div>

                        <div class="col-lg-12 donnt_account">
                            <p>Already have an account? <a href="{{ route('user.login') }}">Login Now!</a></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')
<script>
    // jQuery validation
    $(document).ready(function () {
        $('#register-form').submit(function (e) {
            const pass = $('#password').val();
            const confirm = $('#password_confirmation').val();
            if (pass !== confirm) {
                alert('Passwords do not match!');
                e.preventDefault();
            }
        });
    });
</script>
@include('includes.htmlend')


