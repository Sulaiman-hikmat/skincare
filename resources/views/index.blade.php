@include('partial.header')

{{-- section --}}
<div class="container">
    <section style="margin-top: 80px">
        <div class="container">
            <div class="row">
                <div class="col mt-5">
                    <h1 style="font-size:50px" class="mt-4"><marquee direction="left">Your Plug For Flawless</marquee> <br> <span
                            class="text-success">Skin</span></h1>
                    <p class="ms-4">we're here to empower you with the tools and knowledge you need to achieve your
                        skincare goals.
                        Join us on the path to glowing, radiant skin your journey starts now.</p>
                        <a href="{{route('register')}}" class="btn btn-success btn-lg mb-3">Get started</a>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('images/fair.jpg') }} " height="500" alt="me">
                </div>
            </div>
            <div  style="border-top: 1px solid green; margin-top: 30px; margin-bottom: 20px;"></div>
        </div>
    </section>

    
{{-- signature --}}
<div class="mb-5 mt-5">
<h1 class="text-center mt-3 mb-4">Rejuvenate your complexion with our signature</h1>
<div class="row">
    <div class="col-sm-12 col-md-4 mb-3">
        <div class="col-content d-flex flex-column justify-content-center align-items-center">
            <img class="rounded-circle img-thumbnail border-success mb-3" src="{{ asset('images/Feature-1.jpg') }}"
                style="width: 150px; height: 130px;" alt="">
            <h2 class="change-color mb-3">Skin analysis</h2>
            <p class="mb-3">We believe that there is no universal, one size fits all skin care regimen that will
                leave everybody with glowing skin. There are many factors involved in determining proper skin care.
            </p>
            
            <a href="#" class="btn btn-success">Read more</a>
        </div>
    </div>
    <div class="col-sm-12 col-md-4 mb-3">
        <div class="col-content d-flex flex-column justify-content-center align-items-center">
            <img class="rounded-circle img-thumbnail border-success mb-3" src="{{ asset('images/pedicure.jpeg') }}"
                style="width: 150px; height: 130px;" alt="">
            <h2 class="mb-3">Spa Treatments</h2>
            <p class="mb-3">Pamper yourself from head to toe. For a truly luxurious spa experience,
                indulge our relaxing body treatments as the perfect complement to our rejuvenating facials.</p>
            <a href="#" class="btn btn-success">Read more</a>
        </div>
    </div>
    <div class="col-sm-12 col-md-4 mb-3">
        <div class="col-content d-flex flex-column justify-content-center align-items-center">
            <img class="rounded-circle img-thumbnail border-success mb-3" src="{{ asset('images/choco 1.jpg') }}"
                style="width: 150px; height: 130px;" alt="">
            <h2 class="mb-3">Skin analysis</h2>
            <p class="mb-3">We believe that there is no universal, one size fits all skin care regimen that will
                leave everybody with glowing skin. There are many factors involved in determining proper skin care.
            </p>
            <a href="#" class="btn btn-success">Read more</a>
        </div>
    </div>
</div>
</div>
{{-- signature --}}
{{-- natural --}}
<div class="mb-4 mt-5">
    <h1 class="text-center ">We are Natural, cruelty free skincare </h1>
    <p class="text-center col-11 fs-5"> At Natural, we believe that true beauty comes from nature's own bounty,
        and we're committed to bringing you skincare products that harness the power
        of natural ingredients. We understand the importance of caring for your skin
        without compromising on ethics,
        which is why all our products are cruelty-free, never tested on animals.</p>
</div>
{{-- natural --}}
    </section>
    

    <h1 class="text-center mt-5">Start Your Skincare Jounery </h1>
        {{-- open row --}}
        <div class="row">
            {{-- card-1 --}}
            <div class="col">
                <a href="your_link_here" class="card-link">
                    <div class="card" style="width: 18rem;">
                        <img src="{{ asset('images/jeedah 1.jpg') }}" class="card-img-top" alt="Sunset Over the Sea" />
                        <div class="card-body">
                            <small class="text-muted">Body Cream <i class="bi bi-arrow-right"></i></small>
                        </div>
                    </div>
                </a>
            </div>
            {{-- card-2 --}}
            <div class="col">
                <a href="your_link_here" class="card-link">
                    <div class="card" style="width: 18rem;">
                        <img src="{{ asset('images/scrub.jpg') }}" class="card-img-top" alt="Sunset Over the Sea" />
                        <div class="card-body">
                            <small class="text-muted">Body Scrub <i class="bi bi-arrow-right"></i></small>
                        </div>
                    </div>
                </a>
            </div>
            {{-- card-3 --}}
            <div class="col">
                <a href="your_link_here" class="card-link">
                    <div class="card" style="width: 18rem;">
                        <img src="{{ asset('images/face.jpg') }}" class="card-img-top" alt="" />
                        <div class="card-body">
                            <small class="text-muted">Face Cream <i class="bi bi-arrow-right"></i></small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
       
        

    
</div>
{{-- footer --}}
@include('partial.footer')
{{-- footer --}}
<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/65f190968d261e1b5f6d2ea7/1horppjcg';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
<!--End of Tawk.to Script-->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>
</body>

</html>
