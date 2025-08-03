@include('includes.header')
@include('includes.navbar')

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">
                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Edit Manager</h2>
                        <p>Modify manager details</p>
                    </div>

                    <div class="dashboard_rights res_dash_boxx">
                        <form method="POST" action="{{ route('admin.managers.update', $manager->id) }}" class="cnst-form login_rm02 edit_profile_page" id="manager-form">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                {{-- Name --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name', $manager->name) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{ old('email', $manager->email) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>

                                {{-- Phone --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="{{ old('phone', $manager->phone) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>

                                {{-- Password --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>New Password (leave blank to keep current)</label>
                                        <input type="password" name="password" class="rm_form_fild bg">
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password_confirmation" class="rm_form_fild bg" placeholder="Confirm Password">
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="col-lg-12">
                                    <div class="for_save_changes_tob">
                                        <button type="submit" class="submit_rm for_save_changes">Update Manager</button>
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
    $('#manager-form').validate({
        rules: {
            name: "required",
            email: {
                required: true,
                email: true
            },
            phone: "required",
            password: {
                minlength: 6
            },
            password_confirmation: {
                equalTo: "[name='password']"
            }
        }
    });
</script>
