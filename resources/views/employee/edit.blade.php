@include('includes.header')
@include('includes.navbar')


<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">
                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Edit Profile</h2>
                        <p>Update your personal profile and password</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="dashboard_rights res_dash_boxx">
                        {{-- Profile Update --}}
                        <form method="POST" action="{{ route('employee.profile.update') }}" class="cnst-form login_rm02 edit_profile_page" id="employee-profile-form">
                            @csrf
                            <div class="row">
                                {{-- Name --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>
                                {{-- Email --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>
                                {{-- Phone --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="for_save_changes_tob">
                                        <button type="submit" class="submit_rm for_save_changes">Save Profile</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <hr class="my-4">

                        {{-- Change Password --}}
                        <form method="POST" action="{{ route('employee.profile.changePassword') }}" class="cnst-form login_rm02" id="employee-password-form">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Current Password</label>
                                        <input type="password" name="current_password" class="rm_form_fild bg" required>
                                    </div>
                                </div>
                                <div class="col-lg-6"></div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="password" class="rm_form_fild bg" minlength="6" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password_confirmation" class="rm_form_fild bg" placeholder="Confirm New Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="for_save_changes_tob">
                                        <button type="submit" class="submit_rm for_save_changes">Change Password</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div> <!-- /.col-lg-9 -->
            </div>
        </div>
    </div>
</section>

@include('includes.footer')
@include('includes.javascript')
@include('includes.htmlend')

<script>
    $('#employee-profile-form').validate({
        rules: {
            name: "required",
            email: {
                required: true,
                email: true
            },
            phone: "required"
        }
    });
    $('#employee-password-form').validate({
        rules: {
            current_password: "required",
            password: {
                required: true,
                minlength: 6
            },
            password_confirmation: {
                equalTo: "[name='password']"
            }
        }
    });
</script>
