@extends('templates.front.main')
@section('customcss')
<link rel="stylesheet" href="/assets/css/front/about.css" />
<link rel="stylesheet" href="/plugins/themefisher-font/style.css">
<link rel="stylesheet" href="/plugins/lightbox2/dist/css/lightbox.min.css">
<link rel="stylesheet" href="/plugins/animate/animate.css">
<link rel="stylesheet" href="/plugins/slick/slick.css">
<link rel="stylesheet" href="/plugins/css/style.css">  

<style>
    .tool{
        display: inline-block;
        margin-bottom: 24px;
        text-align: center;
        margin-right: 4%;
        padding: 30px 10px;
        box-shadow: 0px 0px 7px 1px #0002;
        width:45%;
    }

    /* SVG sizes */
    .icon{width:120px;height:120px;display:block;margin:auto}

    /* gentle floating animation variations */
    .float-a{animation:floatA 4.6s ease-in-out infinite}
    .float-b{animation:floatB 5.1s ease-in-out infinite}
    .float-c{animation:floatC 4.2s ease-in-out infinite}
    .float-d{animation:floatD 5.6s ease-in-out infinite}
    .float-e{animation:floatE 4.8s ease-in-out infinite}

    @keyframes floatA{0%{transform:translateY(0)}50%{transform:translateY(-12px)}100%{transform:translateY(0)}}
    @keyframes floatB{0%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-9px) rotate(1deg)}100%{transform:translateY(0) rotate(-1deg)}}
    @keyframes floatC{0%{transform:translateY(0) rotate(-2deg)}50%{transform:translateY(-15px) rotate(2deg)}100%{transform:translateY(0) rotate(-2deg)}}
    @keyframes floatD{0%{transform:translateY(0)}50%{transform:translateY(-7px)}100%{transform:translateY(0)}}
    @keyframes floatE{0%{transform:translateY(0) rotate(3deg)}50%{transform:translateY(-11px) rotate(-3deg)}100%{transform:translateY(0) rotate(3deg)}}

    /* little motion paths */
    .orbit{position:absolute;inset:0;pointer-events:none}
    .orbit .dot{position:absolute;width:18px;height:18px;border-radius:50%;background:var(--accent);box-shadow:0 6px 18px rgba(192,74,44,0.18)}

    /* footer controls */
    .controls{display:flex;gap:10px;position:absolute;left:18px;bottom:18px}
    .btn{background:#fff;padding:8px 12px;border-radius:10px;border:1px solid rgba(0,0,0,0.05);box-shadow:0 6px 18px rgba(0,0,0,0.04);cursor:pointer}
    .btn:active{transform:scale(.98)}

    /* responsive */
    @media (max-width:820px){.stage{height:620px}.tools{flex-wrap:wrap;gap:12px;align-content:flex-start}.tool{width:46%;margin-bottom:20px}}
  </style>

@endsection
@section('body')
<x-banners ctmessage="About Us" bgimg="/images/bg_1.jpg" />
<div class="about-us-page">
<section>
 <div class="container about-us py-md-5">
  <div class="row">
    <div class="col-12 col-md-6 pt-5 pb-5 pb-md-0">
      <h2 class="text-start">Welcome to NGO</h2>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum sed mollitia officiis pariatur distinctio voluptatum? Hic esse obcaecati voluptatum excepturi, quisquam est ipsum! Nulla eum dolorem non amet a odit?</p>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum sed mollitia officiis pariatur distinctio voluptatum? Hic esse obcaecati voluptatum excepturi, quisquam est ipsum! Nulla eum dolorem non amet a odit?</p>
      
    </div>
	<div class="col-12 col-md-6 text-center">
      <img src="/images/company/company-image.jpg" alt="about us" width="100%" class="mt-5">
    </div>
  </div>
 </div>
</section>

<section class="company-mission section-sm bg-gray py-5">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<h2>Our Mission</h2>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Facere in suscipit voluptatum totam dolores assumenda vel, quia earum voluptatem blanditiis vero accusantium saepe aliquid nulla nemo accusamus, culpa inventore! Culpa nemo aspernatur tenetur, at quam aliquid reprehenderit obcaecati dicta illum mollitia, perferendis hic, beatae voluptates? Ex labore, obcaecati harum nam.</p>
				<img src="images/company/company-image-2.jpg" alt="" class="img-fluid mt-3">
			</div>
			<div class="col-md-6">
				<h2>Our Vision</h2>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Facere in suscipit voluptatum totam dolores assumenda vel, quia earum voluptatem blanditiis vero accusantium saepe aliquid nulla nemo accusamus, culpa inventore! Culpa nemo aspernatur tenetur, at quam aliquid reprehenderit obcaecati dicta illum mollitia, perferendis hic, beatae voluptates? Ex labore, obcaecati harum nam.</p>
				<img src="images/company/company-image-3.jpg" alt="" class="img-fluid mt-3">
			</div>
		</div>
	</div>
</section>

<section class="promo-video section-sm py-5">
	<div class="container">
		<div class="row">
			<!-- section title -->
			<div class="col-12">
				<div class="title text-center">
					<h2>Our Promo Video</h2>
					<p>Vestibulum nisl tortor, consectetur quis imperdiet bibendum, laoreet sed arcu.Sed condimentum iaculis ex,
						in faucibus lorem accumsan non. Donec mattis tincidunt metus. Morbi sed tortor a risus luctus dignissim.</p>
					<div class="border"></div>
				</div>
			</div>
			<!-- /section title -->
			<div class="col-md-12 mx-auto">
			<iframe width="100%" height="600" src="https://www.youtube.com/embed/rnqKTJAg8bg?si=5fjcK70q7ALKDLNC" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
			</div>
		</div>
	</div>
</section>

<section class="call-to-action-2 section">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center">
				<h2>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec a tempor eros. Pellentesque elementum nulla sed justo tempor posuere sit amet sit amet ligula.</h2>
			</div>
		</div> 		
	</div>   	
</section>   

<section class="team" id="team">
	<div class="container">
		<div class="row">

			<div class="col-12">
				<div class="title text-center ">
					<h2>Our Team</h2>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Doloremque quasi tempora obcaecati, quis
						similique quos. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Doloremque quasi tempora obcaecati, quis
						similique quos.</p>
					<div class="border mb-3"></div>
				</div>
			</div>
			
			<div class="col-md-4 col-sm-6 ">
				<div class="team-member text-center">
					<div class="member-photo">
						<img class="img-fluid" src="images/team/member-1.jpg" alt="Meghna">
						<div class="mask">
							<ul class="clearfix">
								<li><a href="#"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-google-outline"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-dribbble"></i></a></li>
							</ul>
						</div>
					</div>
					<div class="member-content">
						<h3>Michael Jonson</h3>
						<span>Head Of Marketing</span>
						<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur necessitatibus ullam, culpa odio.</p>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 ">
				<div class="team-member text-center">
					<div class="member-photo">
					   <img class="img-fluid" src="images/team/member-2.jpg" alt="Meghna">
						<div class="mask">
							<ul class="clearfix">
								<li><a href="#"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-google-outline"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-dribbble"></i></a></li>
							</ul>
						</div>
					</div>

					<div class="member-content">
						<h3>Carrick Mollenkamp</h3>
						<span>Web Developer</span>
						<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur necessitatibus ullam, culpa odio.</p>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 ">
				<div class="team-member text-center">
					<div class="member-photo">
					   <img class="img-fluid" src="images/team/member-3.jpg" alt="Meghna">
						<div class="mask">
							<ul class="clearfix">
								<li><a href="#"><i class="tf-ion-social-facebook"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-twitter"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-google-outline"></i></a></li>
								<li><a href="#"><i class="tf-ion-social-dribbble"></i></a></li>
							</ul>
						</div>
					</div>
					<div class="member-content">
						<h3>David Gauthier</h3>
						<span>Head Of Management</span>
						<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur necessitatibus ullam, culpa odio.</p>
					</div>
				</div>
			</div>
		</div> 
	</div> 
</section> 

<section  class="counter-wrapper section-sm py-5">
			<div class="container">
				<div class="row">
					<div class="col-md-12 text-center">
						<div class="title">
							<h2>Award-Winning Agency</h2>
							<p>Vestibulum nisl tortor, consectetur quis imperdiet bibendum, laoreet sed arcu. Sed condimentum iaculis ex, in faucibus lorem accumsan non. Donec mattis tincidunt metus. Morbi sed tortor a risus luctus dignissim.</p>
						</div>
					</div>
					
					<div class="col-md-3 col-sm-6 col-xs-6 text-center " >
						<div class="counters-item">
							<i class="tf-ion-ios-alarm-outline"></i>
							<div>
							    <span class="counter" data-count="150">150</span>
							</div>
							<h3>Happy Clients</h3>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 text-center " >
						<div class="counters-item">
							<i class="tf-ion-ios-analytics-outline"></i>
							<div>
							    <span class="counter" data-count="130">130</span>
							</div>
							<h3>Projects completed</h3>
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 text-center "  >
						<div class="counters-item">
							<i class="tf-ion-ios-compose-outline"></i>
							<div>
							    <span class="counter" data-count="99">90</span>
							</div>
				            <h3>Positive feedback</h3>
							
						</div>
					</div>
					<div class="col-md-3 col-sm-6 col-xs-6 text-center ">
						<div class="counters-item kill-border">
							<i class="tf-ion-ios-bolt-outline"></i>
							<div>
							    <span class="counter" data-count="250">200</span>
							</div>
							<h3>Cups of Coffee</h3>
						</div>
					</div>
					
				</div> 		
			</div>   	
</section>   

<section class="call-to-action section">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center">
				<h2>Let's Create Something Together</h2>
				<p>Proin gravida nibh vel velit auctor aliquet. Aenean sollicudin bibendum auctor, <br> nisi elit consequat ipsum, nesagittis sem nid elit. Duis sed odio sitain elit.</p>
				<a href="/" class="btn btn-main donate-btn2">Contact Us</a>
			</div>
		</div> 		<!-- End row -->
	</div>   	<!-- End container -->
</section>   <!-- End section -->

</div>
@endsection

<script>
    // small behaviour: toggle animations
    const btn = document.getElementById('toggleMotion');
    const reset = document.getElementById('resetBtn');
    let running = true;
    btn.addEventListener('click', ()=>{
      running = !running;
      document.querySelectorAll('.icon').forEach(el=>el.style.animationPlayState = running ? 'running' : 'paused');
      btn.textContent = running ? 'Pause motion' : 'Resume motion';
    });
    reset.addEventListener('click', ()=>{
      // quick visual reset: restart animations
      document.querySelectorAll('.icon').forEach(el=>{
        el.style.animation = 'none';
        void el.offsetWidth;
        // reapply class-based animations
        el.classList.remove('float-a','float-b','float-c','float-d','float-e');
        // small timeout to re-add
        setTimeout(()=>{
          if(el.getAttribute('aria-label').includes('Mortar')) el.classList.add('float-a');
          else if(el.getAttribute('aria-label').includes('batta')) el.classList.add('float-b');
          else if(el.getAttribute('aria-label').includes('Hand')) el.classList.add('float-c');
          else if(el.getAttribute('aria-label').includes('Sieve')) el.classList.add('float-d');
          else el.classList.add('float-e');
          el.style.animationPlayState = running ? 'running' : 'paused';
        },80);
      });
    });

    // accessible keyboard toggle
    document.addEventListener('keydown', (e)=>{
      if(e.key === ' '){ e.preventDefault(); btn.click(); }
    });
  </script>


    <script src="/plugins/jquery/jquery.min.js"></script>
    <script src="/plugins/parallax/jquery.parallax-1.1.3.js"></script>
    <script src="/plugins/lightbox2/dist/js/lightbox.min.js"></script>
    <script src="/plugins/slick/slick.min.js"></script>
    <script src="/plugins/filterizr/jquery.filterizr.min.js"></script>
    <script src="/plugins/smooth-scroll/smooth-scroll.min.js"></script>
    <script src="/plugins/js/script.js"></script>