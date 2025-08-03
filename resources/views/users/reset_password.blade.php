@include('includes.header')

<section class="login_area">
    <div class="container">
        <div class="cnst-form login_rm02">
            <div class="section-title">
                <h2>Reset Password</h2>
                <p>Enter a new password below</p>
            </div>

            @if($errors->any())
                <p style="color:red;">{{ $errors->first() }}</p>
            @endif

            <form method="POST" id="reset-password-form" action="{{ route('user.password.update') }}">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" class="rm_form_fild" required>
                </div>

                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="rm_form_fild" required>
                </div>

                <button type="submit" class="submit_rm">Reset Password</button>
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
        $('#reset-password-form').validate({
            rules: {
                password: {
                    required: true,
                    minlength: 6
                },
                password_confirmation: {
                    required: true,
                    equalTo: '[name="password"]'
                }
            },
            messages: {
                password: {
                    required: "Please enter a new password",
                    minlength: "Password must be at least 6 characters long"
                },
                password_confirmation: {
                    required: "Please confirm your password",
                    equalTo: "Passwords do not match"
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