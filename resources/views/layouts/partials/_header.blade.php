 <header>
     <div class="headerarea headerarea__3 header__sticky header__area">
         <div class="container desktop__menu__wrapper">
             <div class="row">
                 <div class="col-xl-2 col-lg-2 col-md-6">
                     <div class="headerarea__left">
                         <div class="headerarea__left__logo">

                             <a href="{{ route('frontend.index') }}"><img loading="lazy"
                                     src="{{ asset('img/logo/logo_1.png') }}" alt="logo"></a>
                         </div>

                     </div>
                 </div>
                 <div class="col-xl-7 col-lg-7 main_menu_wrap">
                     <div class="headerarea__main__menu">
                         <nav>
                             <ul>
                                 <li class="mega__menu position-static">
                                     <a class="headerarea__has__dropdown scroll-link" href="#home">Home</a>
                                 </li>

                                 <li class="mega__menu position-static">
                                     <a class="headerarea__has__dropdown scroll-link" href="#about">About</a>
                                 </li>
                                 <li class="mega__menu position-static">
                                     <a class="headerarea__has__dropdown scroll-link" href="#courses">Courses</a>
                                 </li>
                                 <li class="mega__menu position-static">
                                     <a class="headerarea__has__dropdown scroll-link" href="#populer">Populer</a>
                                 </li>

                                 <li class="mega__menu position-static">
                                     <a class="headerarea__has__dropdown scroll-link" href="#news">News</a>
                                 </li>
                                 <li>
                                     <a class="headerarea__has__dropdown" href="#">Dashboard</a>
                                 </li>

                             </ul>
                         </nav>
                     </div>
                 </div>
                 <div class="col-xl-3 col-lg-3 col-md-6">
                     <div class="headerarea__right">

                         <div class="header__cart">
                             <a href="#"> <i class="icofont-cart-alt"></i></a>
                             <div class="header__right__dropdown__wrapper">
                                 <div class="header__right__dropdown__inner">
                                     <div class="single__header__right__dropdown">

                                         <div class="header__right__dropdown__img">
                                             <a href="#">
                                                 <img loading="lazy" src="{{ asset('img/grid/cart1.jpg') }}"
                                                     alt="photo">
                                             </a>
                                         </div>
                                         <div class="header__right__dropdown__content">

                                             <a href="shop-product.html">Web Directory</a>
                                             <p>1 x <span class="price">$ 80.00</span></p>

                                         </div>
                                         <div class="header__right__dropdown__close">
                                             <a href="#"><i class="icofont-close-line"></i></a>
                                         </div>
                                     </div>

                                     <div class="single__header__right__dropdown">

                                         <div class="header__right__dropdown__img">
                                             <a href="#">
                                                 <img loading="lazy" src="{{ asset('img/grid/cart2.jpg') }}"
                                                     alt="photo">
                                             </a>
                                         </div>
                                         <div class="header__right__dropdown__content">

                                             <a href="shop-product.html">Design Minois</a>
                                             <p>1 x <span class="price">$ 60.00</span></p>

                                         </div>
                                         <div class="header__right__dropdown__close">
                                             <a href="#"><i class="icofont-close-line"></i></a>
                                         </div>
                                     </div>

                                     <div class="single__header__right__dropdown">

                                         <div class="header__right__dropdown__img">
                                             <a href="#">
                                                 <img loading="lazy" src="{{ asset('img/grid/cart3.jpg') }}"
                                                     alt="photo">
                                             </a>
                                         </div>
                                         <div class="header__right__dropdown__content">

                                             <a href="shop-product.html">Crash Course</a>
                                             <p>1 x <span class="price">$ 70.00</span></p>

                                         </div>
                                         <div class="header__right__dropdown__close">
                                             <a href="#"><i class="icofont-close-line"></i></a>
                                         </div>
                                     </div>
                                 </div>

                                 <p class="dropdown__price">Total: <span>$1,100.00</span>
                                 </p>
                                 <div class="header__right__dropdown__button">
                                     <a href="cart.html" class="white__color">View Cart</a>
                                     <a href="checkout.html" class="blue__color">Checkout</a>
                                 </div>
                             </div>
                         </div>

                         @if (Auth::check())
                             {{-- @dd(Auth::user()) --}}
                             <div class="headerarea__login">
                                 <a href=""><i class="icofont-user-alt-5"></i></a>
                             </div>
                             <div class="headerarea__login">
                                 <a href="/logout" title="Logout">
                                     <i class="icofont-exit"></i>
                                 </a>

                             </div>
                         @else
                             <div class="headerarea__button">
                                 <a href="{{ route('show.login.form') }}">Get Start</a>
                             </div>
                         @endif
                     </div>
                 </div>

             </div>

         </div>


         <div class="container-fluid mob_menu_wrapper">
             <div class="row align-items-center">
                 <div class="col-6">
                     <div class="mobile-logo">
                         <a class="logo__dark" href="#"><img loading="lazy"
                                 src="{{ asset('img/logo/logo_1.png') }}" alt="logo"></a>
                     </div>
                 </div>
                 <div class="col-6">
                     <div class="header-right-wrap">

                         <div class="headerarea__right">

                             <div class="header__cart">
                                 <a href="#"> <i class="icofont-cart-alt"></i></a>
                                 <div class="header__right__dropdown__wrapper">
                                     <div class="header__right__dropdown__inner">
                                         <div class="single__header__right__dropdown">

                                             <div class="header__right__dropdown__img">
                                                 <a href="#">
                                                     <img loading="lazy" src="{{ asset('img/grid/cart1.jpg') }}"
                                                         alt="photo">
                                                 </a>
                                             </div>
                                             <div class="header__right__dropdown__content">

                                                 <a href="shop-product.html">Web Directory</a>
                                                 <p>1 x <span class="price">$ 80.00</span></p>

                                             </div>
                                             <div class="header__right__dropdown__close">
                                                 <a href="#"><i class="icofont-close-line"></i></a>
                                             </div>
                                         </div>

                                         <div class="single__header__right__dropdown">

                                             <div class="header__right__dropdown__img">
                                                 <a href="#">
                                                     <img loading="lazy" src="{{ asset('img/grid/cart2.jpg') }}"
                                                         alt="photo">
                                                 </a>
                                             </div>
                                             <div class="header__right__dropdown__content">

                                                 <a href="shop-product.html">Design Minois</a>
                                                 <p>1 x <span class="price">$ 60.00</span></p>

                                             </div>
                                             <div class="header__right__dropdown__close">
                                                 <a href="#"><i class="icofont-close-line"></i></a>
                                             </div>
                                         </div>

                                         <div class="single__header__right__dropdown">

                                             <div class="header__right__dropdown__img">
                                                 <a href="#">
                                                     <img loading="lazy" src="{{ asset('img/grid/cart3.jpg') }}"
                                                         alt="photo">
                                                 </a>
                                             </div>
                                             <div class="header__right__dropdown__content">

                                                 <a href="shop-product.html">Crash Course</a>
                                                 <p>1 x <span class="price">$ 70.00</span></p>

                                             </div>
                                             <div class="header__right__dropdown__close">
                                                 <a href="#"><i class="icofont-close-line"></i></a>
                                             </div>
                                         </div>
                                     </div>

                                     <p class="dropdown__price">Total: <span>$1,100.00</span>
                                     </p>
                                     <div class="header__right__dropdown__button">
                                         <a href="#" class="white__color">VIEW
                                             CART</a>
                                         <a href="#" class="blue__color">CHECKOUT</a>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="mobile-off-canvas">
                             <a class="mobile-aside-button" href="#"><i
                                     class="icofont-navigation-menu"></i></a>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </header>
