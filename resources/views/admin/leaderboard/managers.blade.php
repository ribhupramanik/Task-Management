@include('includes.header')
@include('includes.navbar')

<section class="banner_cat_topp for_main_category_01">
   <div class="container">
      <div class="breadcrumbs_area cmb">
         <a href="#"><img src="{{asset('images/home.png')}}" alt=""> <strong>Home </strong></a>
         <a href="#">Managers Leaderboard <img src="{{asset('images/rrght.png')}}" alt=""></a>
      </div>
      <div class="main_banner_slider">
         <div class="owl-carousel main_banner">
            <div class="item">
               <img src="{{asset('images/banner.png')}}" alt="">
               <span><h1>Top <strong>Managers</strong></h1></span>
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
            <div class="col-lg-9 col-sm-12">
               <div class="profile_progress">
                  <h2 class="das_headingds"> Managers Leaderboard </h2>
               </div>
               <div class="dashboard_rights">

                  <!-- Filters -->
                  {{-- <form method="GET" class="row mb-4 g-3 align-items-end">
                     <div class="col-md-4">
                        <label>Manager Name</label>
                        <input type="text" name="manager_name" value="{{ request('manager_name') }}" class="form-control" placeholder="Enter manager name">
                     </div>
                     <div class="col-md-3">
                        <label>From Date</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                     </div>
                     <div class="col-md-3">
                        <label>To Date</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                     </div>
                     <div class="col-md-2">
                        <button class="btn btn-primary w-100 mb-1">Filter</button>
                        <a href="{{ route('admin.leaderboard.managers') }}" class="btn btn-secondary w-100">Reset</a>
                     </div>
                  </form> --}}


                  <div class="edit_profile_page border_btm">
                            <div class="login_form_rm">
                                <!-- Filters -->
                                <form method="GET" class="mb-3">
                                    <div class="row">

                                        <div class="col-lg-3 col-md-3">
                                            <div class="form-group">
                                                <label>Manager Name</label>
                                                <input type="text" name="manager_name"
                                                    value="{{ request('manager_name') }}" class="rm_form_fild bg"
                                                    placeholder="Enter Manager name">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <div class="form-group">
                                                <label>From Date</label>
                                                <input type="date" name="from" value="{{ request('from') }}"
                                                    class="rm_form_fild bg">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3">
                                            <div class="form-group">
                                                <label>To Date</label>
                                                <input type="date" name="to" value="{{ request('to') }}"
                                                    class="rm_form_fild bg">
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2">
                                            <div class="Filter_btn">
                                                <button class="btn btn-success mb-3">Filter</button>
                                            </div>
                                        </div>

                                        <div class="col-lg-1 col-md-2">
                                            <div class="Filter_btn">
                                                <a href="{{ route('admin.leaderboard.managers') }}"
                                                    class="btn btn-warning mb-3">Reset</a>
                                            </div>
                                        </div>
                                </form>
                                
                            </div>
                        </div>

                  <!-- Leaderboard Table as cards -->
                  <div class="row">
                     @forelse ($managers as $index => $row)
                        <div class="col-sm-6 col-md-4 mb-4">
                           <div class="dashboxitm">
                              <img src="{{asset('images/user.png')}}" alt="">
                              <div class="stats_bxo">
                                 <h6>#{{ $managers->firstItem() + $index }} - {{ $row->creator->name ?? 'N/A' }}</h6>
                                 <span>Completed: {{ $row->total_completed }}</span>
                              </div>
                           </div>
                        </div>
                     @empty
                        <div class="col-12">
                           <div class="alert alert-warning text-center">No results found.</div>
                        </div>
                     @endforelse
                  </div>
                  <div>
                     {{ $managers->withQueryString()->links() }}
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
