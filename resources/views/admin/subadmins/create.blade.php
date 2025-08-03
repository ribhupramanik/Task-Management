@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
<div class="container">
    <div class="breadcrumbs_area cmb">
        <a href="#"><img src="{{asset('images/home.png')}}" alt=""> <strong>Home </strong> </a>
        <a href="#"> Add Subadmin <img src="{{asset('images/rrght.png')}}" alt=""></a>
	</div>

    <div class="main_banner_slider">
        <div class="owl-carousel main_banner">
            <div class="item"><img src="{{asset('images/banner.png')}}" alt=""><span><h1>Admin added <strong>Banner-1</strong></h1></span></div>
            <div class="item"><img src="{{asset('images/banner1.png')}}" alt=""><span><h1>Admin added <strong class="blc_clor">Banner-2</strong></h1></span></div>
            <div class="item"><img src="{{asset('images/banner2.png')}}" alt=""><span><h1>Admin added <strong>Banner-3</strong></h1></span></div>
        </div>
    </div>
</div>
</section>

<section class="dashboard_sections">
<div class="container">
<div class="dashboard_contents">
<div class="row">

@include('includes.sidebar')

<div class="col-lg-9 col-sm-12">
    <div class="profile_progress">
        <h2 class="das_headingds mt-0">Add Subadmin</h2>
        <p>Fill the form to create a new subadmin</p>
    </div>

    <div class="dashboard_rights res_dash_boxx">
        <div class="cnst-form login_rm02 edit_profile_page">
            <div class="login_form_rm">
                <form id="subadmin-form" method="POST" action="{{ route('admin.subadmins.store') }}">
                    @csrf
                    <div class="row">
                        {{-- Name --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="rm_form_fild bg" placeholder="Enter full name" value="{{ old('name') }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="rm_form_fild bg" placeholder="Enter email" value="{{ old('email') }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="rm_form_fild bg" placeholder="Enter phone number" value="{{ old('phone') }}" required>
                                @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="rm_form_fild bg" placeholder="Enter password" required>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Permissions (checkbox) --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Permissions</label><br>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach($permissions as $perm)
                                        <label class="mr-3">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm }}" 
                                                {{ is_array(old('permissions')) && in_array($perm, old('permissions')) ? 'checked' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $perm)) }}
                                        </label>
                                    @endforeach
                                </div>
                                @error('permissions') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-lg-12">
                            <div class="for_save_changes_tob">
                                <button type="submit" class="submit_rm for_save_changes">Create Subadmin</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
</div>
</div>
</div>
</section>

@include('includes.footer')
@include('includes.javascript')

{{-- jQuery Validation --}}
<script>
$(document).ready(function () {
    $("#subadmin-form").validate({
        rules: {
            name: "required",
            email: {
                required: true,
                email: true
            },
            phone: {
                required: true,
                digits: true
            },
            password: {
                required: true,
                minlength: 6
            },
            "permissions[]": {
                required: true,
                minlength: 1
            }
        },
        messages: {
            name: "Please enter the name",
            email: {
                required: "Please enter email",
                email: "Please enter a valid email"
            },
            phone: {
                required: "Please enter phone number",
                digits: "Only digits allowed"
            },
            password: {
                required: "Please enter a password",
                minlength: "Password must be at least 6 characters"
            },
            "permissions[]": "Please select at least one permission"
        },
        errorElement: "small",
        errorClass: "text-danger",
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });
});
</script>


@include('includes.htmlend')

