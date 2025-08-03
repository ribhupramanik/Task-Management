
<!-- Bootstrap core JavaScript -->
<script src="{{asset('js/jquerymin.js')}}"></script>
<script src="{{asset('js/bootstrap.js')}}"></script>

<script src="{{asset('js/carouselscript.js')}}"></script>
<script src="{{asset('js/owl.carousel.js')}}"></script>

<script type="text/javascript">
	$(document).ready(function() {
		$(".dropdown_downn").click(function() {
			$(".dropdown_menu").slideToggle("slow");
		});
	});
</script>



<!--floating_header-->
<script>
$(window).scroll(function() {    
    var scroll = $(window).scrollTop();

    if (scroll >= 99) {
        $(".header_sec").addClass("floating_header");
    } else {
        $(".header_sec").removeClass("floating_header");
    }
});
</script>



<script>

$(function(){
  const togglePassword = document.querySelector("#togglePassword");
  const password = document.querySelector("#password");
  if(togglePassword){
  togglePassword.addEventListener("click", function () {
      const type = password.getAttribute("type") === "password" ? "text" : "password";
      password.setAttribute("type", type);
      this.classList.toggle("fa-eye");
  });
}
});

$(function(){
  const togglePassword2 = document.querySelector("#togglePassword2");
  const password2 = document.querySelector("#password2");
  if(togglePassword2){
  togglePassword2.addEventListener("click", function () {
      const type = password2.getAttribute("type") === "password" ? "text" : "password";
      password2.setAttribute("type", type);
      this.classList.toggle("fa-eye");
  });
}
});
</script>
