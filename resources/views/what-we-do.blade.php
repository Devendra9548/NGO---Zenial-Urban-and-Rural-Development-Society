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
<x-banners ctmessage="What We Do" bgimg="/images/bg_1.jpg" />
<div class="about-us-page">

<section>
 <div class="container about-us py-md-5">
  <div class="row">
    
	<div class="col-12 col-md-6 text-center">
      <img src="/images/company/company-image.jpg" alt="about us" width="100%" class="mt-5 pe-md-3">
    </div>
    <div class="col-12 col-md-6 pt-5 pb-5 pb-md-0">
      <h2 class="text-start">What We Do</h2>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum sed mollitia officiis pariatur distinctio voluptatum? Hic esse obcaecati voluptatum excepturi, quisquam est ipsum! Nulla eum dolorem non amet a odit?</p>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum sed mollitia officiis pariatur distinctio voluptatum? Hic esse obcaecati voluptatum excepturi, quisquam est ipsum! Nulla eum dolorem non amet a odit?</p>
      
    </div>
  </div>
 </div>
</section>

<section class="service-2 section py-5">
  <div class="container">
    <div class="row">

      <div class="col-12">
        <div class="title text-center">
          <h2>What Do We Offer</h2>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Lorem ipsum dolor sit amet, consectetur
            adipisicing elit. Voluptates, earum. </p>
          <div class="border mb-3"></div>
        </div>
      </div>

      <div class="col-md-12">
        <div class="row text-center">
          <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-alarm-outline"></i>
              <h4>Time Management</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-briefcase-outline"></i>
              <h4>Marketing Ideas</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-email-outline"></i>
              <h4>Mail Support</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
		  <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-email-outline"></i>
              <h4>Mail Support</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
		  <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-email-outline"></i>
              <h4>Mail Support</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="service-item">
              <i class="tf-ion-ios-locked-outline"></i>
              <h4>Secure System</h4>
              <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce vitae risus nec dui venenatis.</p>
            </div>
          </div>
        </div>
      </div>
    </div> 
  </div> 
</section> 

<section class="about-2 section py-5 wearengo" id="about">
	<div class="container">
		<div class="row">

			<div class="col-12">
				<div class="title text-center">
					<h2>We Are NGO</h2>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. consectetur adipisicing elit.  Quibusdam reprehenderit accusamus labore iusto,
						aut, eum itaque illo totam tempora eius. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quibusdam reprehenderit accusamus labore iusto,
						aut, eum itaque illo totam tempora eius.</p>
					<div class="border mb-3"></div>
				</div>
			</div>
			<div class="col-md-6">
				<img src="images/about/about-2.png" class="img-fluid pe-md-5" alt="">
			</div>
			<div class="col-md-6">
				<ul class="checklist">
					<li>Donec sed odio dui. Aenean eu vestibulum.</li>
					<li>Aenean quam. Pellentesque quam venenatis vestibulum.</li>
					<li>Donec sed odio dui. Aenean eu quam vestibulum.</li>
					<li>Etiam porta sem multipage evint mollis pharetra augue.</li>
					<li>Aenean quam. Pellentesque quam venenatis vestibulum.</li>
					<li>Etiam porta sem multipage evint mollis pharetra augue.</li>
				</ul>
				<a href="#" class="btn btn-main mt-20 donate-btn2">Donate Now</a>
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