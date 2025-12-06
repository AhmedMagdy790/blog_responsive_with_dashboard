@extends('layout.front.master')

@section('title', 'Home')

@section('content')

<!-- Home -->
        <section class="home">
            <div class="container">
                <div class="gallery grid">

                    <div class="gallery_item main">
                        <div class="img-holder">
                            <img class="img-cover" src="https://dummyimage.com/100x100/dddddd" alt="">

                            <div class="gallery_content">
                                <span class="badge secondary">Fashion</span>
                                <h3 class="gallery_title">Lorem ipsum dolor sit amet consectetur.</h3>
                                <p class="gallery_text">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                </p>

                                <ul class="gallery-info">
                                    <li>
                                        <img src="https://dummyimage.com/60x60/dddddd" alt="">
                                    </li>
                                    <li>
                                        <p>
                                            By Ahmed
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            20 Oct 2025
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="gallery_item custom">
                        <div class="img-holder">
                            <img class="img-cover" src="https://dummyimage.com/200x200/dddddd" alt="">

                            <div class="gallery_content">
                                <span class="badge secondary">Fashion</span>
                                <h3 class="gallery_title">Lorem ipsum dolor sit consectetur.</h3>

                                <ul class="gallery-info">
                                    <li>
                                        <p>
                                            By Ahmed
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            20 Oct 2025
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="gallery_item g2">
                        <div class="img-holder">
                            <img class="img-cover" src="https://dummyimage.com/200x200/dddddd" alt="">

                            <div class="gallery_content">
                                <span class="badge secondary">Fashion</span>
                                <h3 class="gallery_title">Lorem ipsum dolor.</h3>

                                <ul class="gallery-info">
                                    <li>
                                        <p>
                                            By Ahmed
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            20 Oct 2025
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="img-holder">
                            <img class="img-cover" src="https://dummyimage.com/200x200/dddddd" alt="">

                            <div class="gallery_content">
                                <span class="badge secondary">Fashion</span>
                                <h3 class="gallery_title">Lorem ipsum dolor.</h3>

                                 <ul class="gallery-info">
                                    <li>
                                        <p>
                                            By Ahmed
                                        </p>
                                    </li>
                                    <li>
                                        <p>
                                            20 Oct 2025
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

@endsection