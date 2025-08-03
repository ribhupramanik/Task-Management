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
                <h2>Verify OTP</h2>
                <p>Enter the OTP sent to your phone number</p>
            </div>

            @if($errors->any())
                <p style="color: red;">{{ $errors->first() }}</p>
            @endif

            <div class="login_form_rm">
                <form method="POST" action="{{ route('otp.verify') }}" id="verifyOtpForm">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>OTP Code</label>
                                <input type="text" name="otp" class="rm_form_fild bg"
                                    placeholder="Enter the 6-digit OTP" required>
                                
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="submit_rm">Verify OTP</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
@include('includes.footer')
@include('includes.javascript')
<script>
    $(document).ready(function () {
        $("#verifyOtpForm").validate({
            rules: {
                otp: {
                    required: true,
                    digits: true,
                    minlength: 6,
                    maxlength: 6
                }
            },
            messages: {
                otp: {
                    required: "OTP is required",
                    digits: "Only numbers are allowed",
                    minlength: "OTP must be exactly 6 digits",
                    maxlength: "OTP must be exactly 6 digits"
                }
            }
        });
    });
</script>
@include('includes.htmlend')