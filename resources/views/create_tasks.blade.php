@include('includes.header')


@include('includes.navbar')



<section class="banner_cat_topp for_main_category_01">
<div class="container">

    <div class="breadcrumbs_area cmb">
        <a href="#"><img src="{{asset('images/home.png')}}" alt=""> <strong>Home </strong> </a>
        <a href="#"> Create Listing <img src="{{asset('images/rrght.png')}}" alt=""></a>
	</div>
	<div class="w-100"></div>
            
    
    <div class="main_banner_slider">
        <div class="owl-carousel main_banner">
        
            <div class="item">
                <img src="{{asset('images/banner.png')}}" alt="">
                <span><h1>Admin added <strong>Banner-1</strong></h1></span>
            </div>
            <div class="item">
                <img src="{{asset('images/banner1.png')}}" alt="">
                <span><h1>Admin added <strong class="blc_clor">Banner-2</strong></h1></span>
            </div>
            <div class="item">
                <img src="{{asset('images/banner2.png')}}" alt="">
                <span><h1>Admin added <strong>Banner-3</strong></h1></span>
            </div>
        </div>
    </div>
    
</div>
</section>    

<section class="dashboard_sections">
<div class="container">
<div class="dashboard_contents">
<div class="row">

@include('includes.sidebar')

<div class="col-lg-9 col-sm-12 ">
    <div class="profile_progress">
        <h2 class="das_headingds mt-0">Create Task</h2>
        <p>Assign a task to your employee</p>
    </div>

    <div class="dashboard_rights res_dash_boxx">
        <div class="cnst-form login_rm02 edit_profile_page">
            <div class="login_form_rm">
                <form id="task-form" method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    <div class="row">

                        {{-- Title --}}
                        <div class="col-lg-9 col-md-12">
                            <div class="form-group">
                                <label>Task Title</label>
                                <input type="text" name="title" class="rm_form_fild bg" placeholder="Enter here" value="{{ old('title') }}" required>
                                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <label>Task Description</label>
                                <textarea class="rm_form_fild bg create_text_area" name="description" placeholder="Enter here" required>{{ old('description') }}</textarea>
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Priority --}}
                        <div class="col-lg-4 col-md-4">
                            <div class="form-group">
                                <label>Priority</label>
                                <select class="rm_form_fild bg create_select" name="priority" required>
                                    <option value="">Select</option>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                                @error('priority') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Due Date --}}
                        <div class="col-lg-4 col-md-4">
                            <div class="form-group">
                                <label>Due Date</label>
                                <input type="date" name="due_date" class="rm_form_fild bg" value="{{ old('due_date') }}" required>
                                @error('due_date') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Assigned To --}}
                        <div class="col-lg-4 col-md-4">
                            <div class="form-group">
                                <label>Assign To</label>
                                <select class="rm_form_fild bg create_select" name="assigned_to" required>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('assigned_to') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('assigned_to') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="col-lg-12">
                            <div class="for_save_changes_tob">
                                <button type="submit" class="submit_rm for_save_changes">Create Task</button>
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
@include('includes.htmlend')
