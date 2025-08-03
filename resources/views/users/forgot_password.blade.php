@include('includes.header')

<section class="login_area">
    <div class="container">
        <div class="cnst-form login_rm02">
            <div class="section-title">
                <h2>Forgot Password</h2>
                <p>Enter your registered phone number to receive an OTP</p>
            </div>

            @if($errors->any())
                <p style="color:red;">{{ $errors->first() }}</p>
            @endif

            <form method="POST" id="forgot-password-form" action="{{ route('user.forgot.send') }}">
                @csrf
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="rm_form_fild bg" placeholder="Enter your phone number"
                        required>
                </div>
                <button type="submit" class="submit_rm">Send OTP</button>
            </form>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
    $(document).ready(function () {
        $('#forgot-password-form').validate({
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
                    required: "Please enter your phone number",
                    digits: "Phone number must contain digits only",
                    minlength: "Phone number must be at least 10 digits",
                    maxlength: "Phone number cannot exceed 15 digits"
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