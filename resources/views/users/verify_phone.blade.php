@include('includes.header')

<div class="tob_header">
    <div class="container">
        <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="" /></a>
        <div class="header_dropdown_area">
            <a href="#" class="dropdown_downn">
                <img src="{{ asset('images/my_location.png') }}" alt="" /> Fairbanks, Alaska 340
                <em><img src="{{ asset('images/chevron-down-1.png') }}" alt="" /></em>
            </a>
        </div>
    </div>
</div>

<header class="header_sec">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light nav_top header_two">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="" /></a>
        </nav>
    </div>
</header>

<section class="login_area">
    <div class="container">
        <div class="cnst-form login_rm02">
            <div class="section-title">
                <h2>Verify Phone</h2>
                <p>Please enter your phone number to receive an OTP</p>
            </div>

            @if($errors->any())
                <p style="color: red;">{{ $errors->first() }}</p>
            @endif

            <div class="login_form_rm">
                <form method="POST" action="{{ route('send.otp') }}" id="verifyPhoneForm">
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" class="rm_form_fild bg"
                                    placeholder="Enter your phone number" required
                                    value="{{ old('phone', session('phone')) }}">
                                <em><img src="{{ asset('images/select_bbg.png') }}" alt=""></em>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="submit_rm">Send OTP</button>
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
        $("#verifyPhoneForm").validate({
            rules: {
                phone: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 15
                }
            },
            messages: {
                phone: {
                    required: "Phone number is required",
                    digits: "Only numeric characters allowed",
                    minlength: "Phone number must be at least 10 digits",
                    maxlength: "Phone number must not exceed 15 digits"
                }
            }
        });
    });
</script>
@include('includes.htmlend')