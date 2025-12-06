   @extends('layout.front.master')

@section('title', 'example')

@section('content')


<section class="contact-us">
   
    <div class="container">
        <div class="contact_us-content">
            <h1>Contact Us</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Sit?</p>
            <div class="contact_us-form">
                <form action="">
                    <div class="form-row">
                        <div class="group-form">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="email" placeholder="Enter your Email">
                        </div>
                        <div class="group-form">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="name" placeholder="Enter your name">
                        </div>
                    </div>
                    <div class="buttons">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>

            <div class="contact-us_details">
                <div class="list">
                    <div class="item">
                        <span class="icon">
                            <i class='bx  bx-phone'  ></i> 
                        </span>
                        <h3>PHONE</h3>
                        <span>004381273287</span>
                        <span>004381273544</span>
                    </div>
                        <div class="item">
                        <span class="icon">
                            <i class='bx  bx-phone'  ></i> 
                        </span>
                        <h3>PHONE</h3>
                        <span>004381273287</span>
                        <span>004381273544</span>
                    </div>
                        <div class="item">
                            <span class="icon">
                            <i class='bx  bx-phone'  ></i> 
                        </span>
                        <h3>PHONE</h3>
                        <span>004381273287</span>
                        <span>004381273544</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection