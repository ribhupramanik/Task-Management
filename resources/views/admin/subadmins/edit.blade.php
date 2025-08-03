@include('includes.header')
@include('includes.navbar')

<section class="dashboard_sections">
    <div class="container">
        <div class="dashboard_contents">
            <div class="row">
                @include('includes.sidebar')

                <div class="col-lg-9 col-sm-12">
                    <div class="profile_progress">
                        <h2 class="das_headingds mt-0">Edit Subadmin</h2>
                        <p>Modify subadmin details and permissions</p>
                    </div>

                    <div class="dashboard_rights res_dash_boxx">
                        <form method="POST" action="{{ route('admin.subadmins.update', $subadmin->id) }}" class="cnst-form login_rm02 edit_profile_page" id="subadmin-form">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                {{-- Name --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name', $subadmin->name) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{ old('email', $subadmin->email) }}" class="rm_form_fild bg" required>
                                    </div>
                                </div>

                                {{-- Phone --}}
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" value="{{ old('phone', $subadmin->phone) }}" class="rm_form_fild bg" required>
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

                                {{-- Permissions --}}
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Permissions</label><br>
                                        @foreach ($permissions as $permission)
                                            <label style="margin-right:15px;">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                                    {{ in_array($permission, json_decode($subadmin->permissions ?? '[]')) ? 'checked' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $permission)) }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="col-lg-12">
                                    <div class="for_save_changes_tob">
                                        <button type="submit" class="submit_rm for_save_changes">Update Subadmin</button>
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
    $('#subadmin-form').validate({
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
