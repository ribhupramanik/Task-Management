@include('includes.header')


@include('includes.navbar')



<section class="banner_cat_topp for_main_category_01">
   <div class="container">

      <div class="breadcrumbs_area cmb">
         <a href="#"><img src="{{asset('images/home.png')}}" alt=""> <strong>Home </strong> </a>
         <a href="#">Dashboard <img src="{{asset('images/rrght.png')}}" alt=""></a>
      </div>
      <div class="w-100"></div>


      <div class="main_banner_slider">
         <div class="owl-carousel main_banner">

            <div class="item">
               <img src="{{asset('images/banner.png')}}" alt="">
               <span>
                  <h1>Admin added <strong>Banner-1</strong></h1>
               </span>
            </div>
            <div class="item">
               <img src="{{asset('images/banner1.png')}}" alt="">
               <span>
                  <h1>Admin added <strong class="blc_clor">Banner-2</strong></h1>
               </span>
            </div>
            <div class="item">
               <img src="{{asset('images/banner2.png')}}" alt="">
               <span>
                  <h1>Admin added <strong>Banner-3</strong></h1>
               </span>
            </div>
         </div>
      </div>

   </div>
</section>






<section class="dashboard_sections">
   <div class="container">
      <div class="dashboard_contents">
         <div class="row">


            <!--left-->
            @include('includes.sidebar')


            <!--right-->
            <div class="col-lg-9 col-sm-12 ">
               <div class="profile_progress">
                  <h2 class="das_headingds"> Dashboard </h2>
               </div>

               <div class="dashboard_rights res_dash_boxx">
                  <div class="bord_infoo">
                     <h3><img src="{{asset('images/Container-3.png')}}"> Hi, {{ auth()->guard('admin')->user()->name ?? 'Admin' }} welcome
                        to our Platform</h3>
                     <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        the industry's standard dummy text ever since the, when an unknown printer took a galley of type
                        and scrambled it to make a type specimen book.</p>
                  </div>

                  <div class="row">
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon02.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Managers</h6>
                              <span>{{ $totalManagers }}</span>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon03.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Employees</h6>
                              <span>{{ $totalEmployees }}</span>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon04.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Subadmins</h6>
                              <span>{{ $totalSubadmins }}</span>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="row mt-4">
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon02.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Admins</h6>
                              <span>{{ $totalAdmins }}</span>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon02.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Total Tasks</h6>
                              <span>{{ $totalTasks }}</span>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/trending-up.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Completed Tasks</h6>
                              <span>{{ $totalCompleted }}</span>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row mt-2">
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon03.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>Pending Tasks</h6>
                              <span>{{ $totalPending }}</span>
                           </div>
                        </div>
                     </div>
                     <div class="col-sm-6 col-md-4">
                        <div class="dashboxitm">
                           <img src="{{asset('images/icon04.png')}}" alt="">
                           <div class="stats_bxo">
                              <h6>In Progress Tasks</h6>
                              <span>{{ $totalInProgress }}</span>
                           </div>
                        </div>
                     </div>
                  </div>

               </div>



               <div class="dashboard_rights">
                  <h3>Recently Posted My Listings</h3>
                  <!--1-->
                  <div class="main_category_boxx">
                     <div class="row mt-4">
                        <div class="col-md-6">
                           <div class="dashboxitm">
                              <img src="{{asset('images/user.png')}}" alt="">
                              <div class="stats_bxo">
                                 <h6>Top Employee (Most Completed Tasks)</h6>
                                 <span>{{ $topEmployee }}</span>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="dashboxitm">
                              <img src="{{asset('images/user.png')}}" alt="">
                              <div class="stats_bxo">
                                 <h6>Top Manager (Most Completed Task Assignments)</h6>
                                 <span>{{ $topManager }}</span>
                              </div>
                           </div>
                        </div>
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