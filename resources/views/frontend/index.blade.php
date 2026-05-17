@extends('frontend.layout')

@section('css-custom-files')
@endsection

@section('js-custom-files')
@endsection

@section('content')








   <!-- Start slides -->
   <div id="slides" class="cover-slides">
      <ul class="slides-container">
        <li class="text-center">
          <img src="images/slider-01.jpg" alt="" />
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                <h1 class="m-b-20">
                  <strong
                    >Welcome To <br />
                    Berla Store</strong
                  >
                </h1>
                <p class="m-b-40">
                  Immerse yourself in a world of exquisite tastes and
                  <br />
                  culinary delights with our premium offerings.
                </p>
              </div>
            </div>
          </div>
        </li>
        <li class="text-center">
          <img src="images/slider-02.jpg" alt="" />
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                <h1 class="m-b-20">
                  <strong
                    >Savor the Finest
                    <br />
                    Selections at Pearla</strong
                  >
                </h1>
                <p class="m-b-40">
                  Enjoy a shopping experience like no other, where you can find
                  the
                  <br />
                  finest selections to enhance your culinary creations.
                </p>
              </div>
            </div>
          </div>
        </li>
        <li class="text-center">
          <img src="images/slider-03.jpg" alt="" />
          <div class="container">
            <div class="row">
              <div class="col-md-12">
                <h1 class="m-b-20">
                  <strong
                    >Discover Fresh
                    <br />
                    Flavors at Pearla</strong
                  >
                </h1>
                <p class="m-b-40">
                  Explore a variety of fresh and high-quality ingredients
                  <br />
                  that will elevate your cooking experience.
                </p>
              </div>
            </div>
          </div>
        </li>
      </ul>
      <div class="slides-navigation">
        <a href="#" class="next"
          ><i class="fa fa-angle-right" aria-hidden="true"></i
        ></a>
        <a href="#" class="prev"
          ><i class="fa fa-angle-left" aria-hidden="true"></i
        ></a>
      </div>
    </div>
    <!-- End slides -->

    <!-- Start Menu -->
    <div class="menu-box">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="heading-title text-center">
              <h2>Best Products</h2>
              <p>
                Discover a world of culinary excellence in our All Products
                section at Pearla. From premium oils and vinegars to handcrafted
                pastas and decadent sweets, our curated selection promises to
                elevate your culinary creations. Explore a diverse array of
                gourmet treasures sourced from around the globe and indulge in
                the finest flavors and ingredients.
              </p>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-12">
            <div class="special-menu text-center">
              <div class="button-group filter-button-group">
                <button class="active" data-filter="*">Best Seller</button>
                <button data-filter=".Vegetables">Vegetables and Fruits</button>
                <button data-filter=".Bakery">Bakery and Sweets</button>
                <button data-filter=".meet">Meat and Fish</button>
              </div>
            </div>
          </div>
        </div>

        <div class="row special-list">
          

          <div class="col-lg-4 col-md-6 special-grid Bakery">
            <div class="gallery-single fix">
              <img src="images/img-04.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Bakery 1</h4>
                 
                <h5>$15.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid Bakery">
            <div class="gallery-single fix">
              <img src="images/img-05.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Bakery 2</h4>
                 
                <h5>$18.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid Bakery">
            <div class="gallery-single fix">
              <img src="images/img-06.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Bakery 3</h4>
                 
                <h5>$20.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

		  <div class="col-lg-4 col-md-6 special-grid Vegetables">
            <div class="gallery-single fix">
              <img src="images/img-01.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Vegetables 1</h4>
                 
                <h5>$7.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid Vegetables">
            <div class="gallery-single fix">
              <img src="images/img-02.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Vegetables 2</h4>
                 
                <h5>$9.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid Vegetables">
            <div class="gallery-single fix">
              <img src="images/img-03.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special Vegetables 3</h4>
                 
                <h5>$10.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>


          <div class="col-lg-4 col-md-6 special-grid meet">
            <div class="gallery-single fix">
              <img src="images/img-07.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special meet 1</h4>
                 
                <h5>$25.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid meet">
            <div class="gallery-single fix">
              <img src="images/img-08.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special meet 2</h4>
                 
                <h5>$22.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 special-grid meet">
            <div class="gallery-single fix">
              <img src="images/img-09.jpg" class="img-fluid" alt="Image" />
              <div class="why-text">
                <h4>Special meet 3</h4>
                 
                <h5>$24.79</h5>

				<a  href="/product" class="show-product">Show Product</a>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Menu -->
@endsection