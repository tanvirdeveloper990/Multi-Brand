@extends('layouts.app')

@section('title', 'Home')

@section('content')


<main>
   <!-- ===================== BANNER SLIDER (custom, no external plugin) ===================== -->
<section class="banner-section">
    <div class="container">
        <div class="banner-slider" id="bannerSlider">
            <div class="banner-track" id="bannerTrack">

              @foreach($banner as $item)
                <div class="banner-slide"
                    style="background-image:linear-gradient(90deg, rgba(15,15,15,.88) 0%, rgba(15,15,15,.45) 55%, rgba(15,15,15,.05) 85%), url('{{ $item->image ? Storage::url($item->image) : asset('assets/img/default-banner.jpg') }}')">
                    <div class="banner-content">
                        <span class="banner-eyebrow">New Season Arrivals</span>
                        <h1>STEP INTO <span>COMFORT</span></h1>
                        <p>Stylish. Durable. Everyday.</p>
                        <a href="#" class="btn-shop">Shop Now <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
              @endforeach

            </div>

            @if($banner->count() > 1)
                <button class="banner-arrow banner-prev" id="bannerPrev"><i class="bi bi-chevron-left"></i></button>
                <button class="banner-arrow banner-next" id="bannerNext"><i class="bi bi-chevron-right"></i></button>

                <div class="banner-dots" id="bannerDots">
                    @foreach($banner as $index => $item)
                        <button class="{{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
    <!-- ===================== POPULAR CATEGORIES ===================== -->
    <section class="categories-section">
        <div class="container">
            <div class="section-title text-center">
                <h2>POPULAR <span>CATEGORIES</span></h2>
            </div>

            <div class="category-scroll">
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=200&q=80"
                            alt="Running">
                    </div>
                    <span>Running</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&q=80" alt="Casual">
                    </div>
                    <span>Casual</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=200&q=80" alt="Sports">
                    </div>
                    <span>Sports</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=200&q=80"
                            alt="Training">
                    </div>
                    <span>Training</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=200&q=80"
                            alt="Walking">
                    </div>
                    <span>Walking</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1465453869711-7e174808ace9?w=200&q=80"
                            alt="Sandals">
                    </div>
                    <span>Sandals</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=200&q=80" alt="Kids">
                    </div>
                    <span>Kids</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1465453869711-7e174808ace9?w=200&q=80"
                            alt="Sandals">
                    </div>
                    <span>Sandals</span>
                </a>
                <a href="#" class="category-card">
                    <div class="category-img-wrap">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=200&q=80" alt="Casual">
                    </div>
                    <span>Casual</span>
                </a>
            </div>
        </div>
    </section>



    <!-- ===================== new arrivals ===================== -->
    <section class="deals-section">
        <div class="container">

            <!-- Header -->
            <div class="deals-header d-flex align-items-center justify-content-center"
                style="justify-content:center; text-align:center;">
                <h2 class="deals-title" style="text-align:center; width:100%;">New <span>Arrivals</span></h2>
            </div>

            <!-- Product Grid -->
            <div class="row g-3 g-md-4">

                <!-- Product Card 1 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <a href="product-sngle.html">
                            <div class="product-img-wrap">
                                <span class="discount-badge">
                                    <span class="discount-amt">৳9</span>
                                    <span class="discount-label">Off</span>
                                </span>
                                <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                                <a href="product-sangle.html">
                                    <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                        alt="Product" class="img-default">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                        alt="Product Hover" class="img-hover">
                                </a>
                            </div>
                            <div class="product-body">
                                <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                                <div class="product-price">
                                    <span class="price-old">৳3,665</span>
                                    <span class="price-new">৳2,199</span>
                                </div>
                                <button class="btn-add-cart">
                                    <i class="bi bi-plus-lg"></i> Add to Bag
                                </button>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- Card 1 End -->

                <!-- Product Card 2 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 2 End -->

                <!-- Product Card 3 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1518002054494-3a6f94352e9d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1465453869711-7e174808ace9?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 3 End -->

                <!-- Product Card 4 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 4 End -->

                <!-- Product Card 5 -->
                <!-- Product Card 5 -->
                <div class="col-6 col-md-4 col-lg d-none d-md-block">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 5 End -->
                <!-- Card 5 End -->

                <!-- আরও কার্ড দরকার হলে উপরের যেকোনো Card ব্লক (col-6 col-md-4 col-lg দিয়ে শুরু) কপি করে পেস্ট করো -->

            </div>
        </div>
    </section>

    <!-- ===================== SPECIAL DEALS / PRODUCT GRID ===================== -->
    <section class="deals-section">
        <div class="container">

            <!-- Header -->
            <div class="deals-header d-flex align-items-center justify-content-between">
                <h2 class="deals-title"><span>Apex</span> </h2>
                <a href="#" class="btn-see-all">See All</a>
            </div>

            <!-- Product Grid -->
            <div class="row g-3 g-md-4">

                <!-- Product Card 1 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <a href="product-sangle.html">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="product-sangle.html">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                        </a>
                    </div>
                </div>
                <!-- Card 1 End -->

                <!-- Product Card 2 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 2 End -->

                <!-- Product Card 3 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1518002054494-3a6f94352e9d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1465453869711-7e174808ace9?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 3 End -->

                <!-- Product Card 4 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 4 End -->

                <!-- Product Card 5 -->
                <!-- Product Card 5 -->
                <div class="col-6 col-md-4 col-lg d-none d-md-block">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 5 End -->
                <!-- Card 5 End -->

                <!-- আরও কার্ড দরকার হলে উপরের যেকোনো Card ব্লক (col-6 col-md-4 col-lg দিয়ে শুরু) কপি করে পেস্ট করো -->

            </div>
        </div>
    </section>
    <!-- ===================== SPECIAL DEALS / PRODUCT GRID 3===================== -->
    <section class="deals-section">
        <div class="container">

            <!-- Header -->
            <div class="deals-header d-flex align-items-center justify-content-between">
                <h2 class="deals-title"><span>women</span> </h2>
                <a href="#" class="btn-see-all">See All</a>
            </div>

            <!-- Product Grid -->
            <div class="row g-3 g-md-4">

                <!-- Product Card 1 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="product-sangle.html">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 1 End -->

                <!-- Product Card 2 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 2 End -->

                <!-- Product Card 3 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1518002054494-3a6f94352e9d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1465453869711-7e174808ace9?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 3 End -->

                <!-- Product Card 4 -->
                <div class="col-6 col-md-4 col-lg">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 4 End -->

                <!-- Product Card 5 -->
                <!-- Product Card 5 -->
                <div class="col-6 col-md-4 col-lg d-none d-md-block">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <span class="discount-badge">
                                <span class="discount-amt">৳9</span>
                                <span class="discount-label">Off</span>
                            </span>
                            <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
                            <a href="./productDetails.html">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=300&q=80"
                                    alt="Product" class="img-default">
                                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=300&q=80"
                                    alt="Product Hover" class="img-hover">
                            </a>
                        </div>
                        <div class="product-body">
                            <h3 class="product-title">RGB Gaming Mouse Pad, Extra Large Soft Led Extended...</h3>
                            <div class="product-price">
                                <span class="price-old">৳3,665</span>
                                <span class="price-new">৳2,199</span>
                            </div>
                            <button class="btn-add-cart">
                                <i class="bi bi-plus-lg"></i> Add to Bag
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Card 5 End -->
                <!-- Card 5 End -->

                <!-- আরও কার্ড দরকার হলে উপরের যেকোনো Card ব্লক (col-6 col-md-4 col-lg দিয়ে শুরু) কপি করে পেস্ট করো -->

            </div>
        </div>
    </section>

    <!-- ===== REVIEW SECTION ===== -->
    <section class="review-section">
        <div class="container">
            <div class="section-title-wrap mb-4">
                <h2>What Our Customers Are Saying</h2>
            </div>

            <div class="slides-wrapper">
                <div class="slides-track" id="slidesTrack">

                    <!-- Review Card 1 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/download.jpg" alt="Mawardi Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Mawardi Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review Card 2 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/man.jpg" alt="Tanvir Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Tanvir Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review Card 3 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/images.jpg" alt="Mawardi Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Mawardi Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review Card 4 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/images.jpg" alt="Tanvir Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Tanvir Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review Card 5 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/man.jpg" alt="Mawardi Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Mawardi Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Review Card 6 -->
                    <div class="slide-item">
                        <div class="review-card d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="./assets/img/customer/download.jpg" alt="Mawardi Khan" class="reviewer-img">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size:.9rem;">Mawardi Khan</h6>
                                    <div class="star-rating">
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-on"></i>
                                        <i class="fa-solid fa-star star-off"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="review-body flex-grow-1">
                                <p>Great product! It exceeded my expectations, and the quality is excellent. Highly
                                    recommend it!</p>
                            </div>
                        </div>
                    </div>

                </div><!-- /slides-track -->
            </div><!-- /slides-wrapper -->

            <!-- Dots -->
            <div class="slider-dots" id="sliderDots"></div>

        </div>
    </section>
    <!-- ===================== PERKS STRIP ===================== -->
    <section class="perks-strip">
        <div class="container">
            <div class="row text-center g-3">
                <div class="col-6 col-md-3">
                    <i class="bi bi-truck"></i>
                    <p>Free Delivery<span>Orders over ৳2000</span></p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="bi bi-patch-check"></i>
                    <p>100% Genuine<span>Original products only</span></p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="bi bi-arrow-repeat"></i>
                    <p>Easy Returns<span>7 days return policy</span></p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="bi bi-headset"></i>
                    <p>Support 24/7<span>Dedicated support</span></p>
                </div>
            </div>
        </div>
    </section>

</main>

@endsection

@section('script')
<script>
  function trackProductClick(productId, productName, price, listName) {
    // GTM — select_item
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      ecommerce: null
    });
    window.dataLayer.push({
      event: 'select_item',
      page_type: 'listing',
      ecommerce: {
        item_list_name: listName,
        currency: 'BDT',
        items: [{
          item_id: String(productId),
          item_name: productName,
          item_list_name: listName,
          price: price,
          quantity: 1
        }]
      }
    });

    // Facebook Pixel — ViewContent (listing থেকে click)
    fbq('trackCustom', 'ProductClick', {
      content_ids: [String(productId)],
      content_name: productName,
      content_type: 'product',
      value: price,
      currency: 'BDT',
      list_name: listName
    });
  }


  function trackCategoryView(categoryId, categoryName) {
    // GTM — view_item_list
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      ecommerce: null
    });
    window.dataLayer.push({
      event: 'view_item_list',
      page_type: 'listing',
      ecommerce: {
        item_list_name: categoryName,
        item_list_id: String(categoryId)
      }
    });

    // Facebook Pixel
    fbq('trackCustom', 'CategoryView', {
      content_category: categoryName,
      content_ids: [String(categoryId)]
    });
  }
</script>
@endsection