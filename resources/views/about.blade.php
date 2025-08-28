@include('partial.header')
<section>
<div class="container">
        <h1 class="text-success text-center">About us</h1>

        
     <div class="row mt-5">
        <div class="col">
        <img src="{{asset('images/choco 1.jpg')}}"></img>
        </div>
        <div class="col mt-5">
            <p class="font-weight-bold" style="margin-top: 8rem">Welcome to Jeedah Essentials, where beauty meets science and nature. 
                We're passionate about helping you achieve healthy, radiant
                 skin through our innovative skincare solutions</p>
        </div>
                </div>
                
     <div class="row">
        <div class="col mt-5">
        <p>At Jeedah Essential, our journey began with a simple belief: that skincare should be effective,
        safe, and accessible to all. Founded by Sulaiman Majidah in [2019], we set out to revolutionize the beauty
         industry by combining cutting-edge science with the power of natural ingredients.</p>
        <p>Driven by a commitment to research and development, we formulate our products using the latest advancements in skincare
        science. Our team of experts works tirelessly to create potent, results-driven formulas that deliver visible improvements
         in skin health and appearance. We believe in harnessing the best of nature's bounty, selecting only the finest botanical 
         extracts, antioxidants, and vitamins to nourish and rejuvenate your skin.</p>
        </div>
        <div class="col mt-5">
        <p>At Jeedah Essentials, we're more than just a beauty company – we're your partners in skincare.
        Whether you're struggling with acne, aging, or simply seeking to enhance your natural beauty, 
         we're here to support and empower you on your skincare journey. From personalized product 
        recommendations to expert skincare advice, we're committed to helping you achieve the healthy, 
        glowing skin you deserve.</p>
        <p>At Jeedah Essentials, transparency is at the core of everything we do. We believe in honesty 
        and integrity, from the sourcing of our ingredients to the manufacturing of our products.
        You can trust that what you see on our labels is what you get – no hidden fillers or harmful chemicals.
        We're committed to providing you with skincare products you can feel good about using.</p>
        </div>
     </div>
      {{-- why --}}
    <section class="mt-5">
      <div class="row">
          <div class="col mb-5">

              <img src="{{ asset('images/cream 1.jpg') }}" alt="">
          </div>
          <div class="col">
              <h2 class="text-center text-success">Why Choose Us</h2>
              <p> Our skincare formulations are crafted using carefully selected natural ingredients
                  known for their efficacy and safety. We believe in harnessing the power of nature to
                  deliver real results, without compromising on quality or integrity.</p>
              <p>
                  our skincare products are formulated using cutting-edge scientific techniques and technologies.
                  Each product undergoes rigorous testing to ensure maximum effectiveness and safety for all skin
                  types.
                  Whether you're dealing with acne, aging, dryness, or sensitivity, we offer a comprehensive range of
                  skincare
                  solutions designed to address your specific concerns. From gentle cleansers to potent serums, we
                  have
                  everything
                  you need to achieve healthy, radiant skin.
                  You can trust that what you see on our labels is what you get – no hidden ingredients or misleading
                  claims.
                  We're here to empower you with the knowledge you need to make informed choices about your skincare.
              </p>
              <p>Your satisfaction is our top priority. Our dedicated customer service team is here to assist you
                  every
                  step
                  of the way, from product recommendations to skincare advice. We're committed to providing an
                  exceptional
                  shopping
                  experience that exceeds your expectations.
              </p>
          </div>
      </div>
      {{-- why choose us --}}
      <div class="card-group">
        <div class="card">
          <img class="card-img-top" src="{{asset('images/product.jpg')}}" alt="Card image cap">
        </div>
        <div class="card bg-dark">
          <div class="card-body">
            <h2 class="card-title text-success">Nurture Your Skin with Nature's Best Ingredients and Vitamins</h2>
            <p class="card-text text-white">Our box is a set of the best-in-class cosmetic products.</p>
            <h6 class="card-text text-white">From herbs to essential oils, natural and organic ingredients have been used for
                centuries to nourish and protect skin. With the right blend of vitamins and minerals,
                you can give your skin the nourishment it needs to look its best.</h3>
          </div>
         
        </div>
      </div>

</div>
</section>










@include('partial.footer')