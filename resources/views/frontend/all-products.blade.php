@extends('frontend.layout')

@section('css-custom-files')
<style>
    .wrapper {
        width: 95%;
        text-align: center;
        margin: 35px 0px;
    }

    .wrapper #search-container {
        margin: 1em 0;
    }

    .wrapper #search-container input {
        background-color: transparent;
        width: 40%;
        border: 2px solid #ddd;
        padding: 1em 0.3em;
    }

    .wrapper #search-container input:focus {
        border: 2px solid #d0a772 !important;
        outline: 0px !important;
        box-shadow: none !important;
    }

    .wrapper #search-container button {
        padding: 1em 2em;
        margin-left: 1em;
        background-color: #d0a772;
        color: #ffffff;
        border-radius: 5px;
        margin-top: 0.5em;
        border: 0px;
        outline: 0px;
        box-shadow: none;
        cursor: pointer;
    }

    .wrapper .button-value {
        border: 2px solid #d0a772;
        padding: 1em 2.2em;
        border-radius: 3em;
        background-color: transparent;
        color: #d0a772;
        cursor: pointer;
    }

    .wrapper .active {
        background-color: #d0a772;
        color: #ffffff;
    }

    .wrapper #products {
        display: grid;
        grid-template-columns: auto auto auto;
        grid-column-gap: 1.5em;
        padding: 2em 0;
        justify-content: space-evenly;
    }

    .wrapper .card {
        background-color: #ffffff;
        max-width: 18em;
        margin-top: 1em;
        padding: 1em;
        border-radius: 5px;
        box-shadow: 1em 2em 2.5em rgba(1, 2, 68, 0.08);
    }

    .wrapper .image-container {
        text-align: center;
    }

    .wrapper img {
        max-width: 100%;
        object-fit: contain;
        height: 15em;
    }

    .wrapper .container {
        padding-top: 1em;
        color: #110f29;
    }

    .wrapper .container h5 {
        font-weight: 500;
    }

    .wrapper .hide {
        display: none;
    }

    @media screen and (max-width: 720px) {
        .wrapper img {
            max-width: 100%;
            object-fit: contain;
            height: 10em;
        }

        .wrapper .card {
            max-width: 10em;
            margin-top: 1em;
        }

        .wrapper #products {
            grid-template-columns: auto auto;
            grid-column-gap: 1em;
        }
    }
</style>
@endsection

@section('js-custom-files')
  <!-- filter and show all products -->
  <script src="js/products.js"></script>
@endsection

@section('content')

    <!-- Start All Pages -->
    <div class="all-page-title page-breadcrumb">
      <div class="container text-center">
        <div class="row">
          <div class="col-lg-12">
            <h1>All Products</h1>
          </div>
        </div>
      </div>
    </div>
    <!-- End All Pages -->

    <!-- Start All Products -->
    <div class="wrapper">
      <div id="search-container">
        <input
          type="search"
          id="search-input"
          placeholder="Search product name here.."
        />
        <button id="search">Search In All</button>
      </div>
      <div id="buttons">
        <button class="button-value" onclick="filterProduct('all')">All</button>

        <button class="button-value" onclick="filterProduct('Fruits')">
          Fruits
        </button>
        <button class="button-value" onclick="filterProduct('Vegetables')">
          Vegetables
        </button>
        <button class="button-value" onclick="filterProduct('Meat')">
          Meat
        </button>
        <button class="button-value" onclick="filterProduct('Beverages')">
          Beverages
        </button>
      </div>
      <div id="products"></div>
    </div>
    <!-- End All Products -->

@endsection