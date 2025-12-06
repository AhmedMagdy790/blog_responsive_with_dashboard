@extends('layouts.admin')

@section('content')

    <div class="container">
        <div class="content-page">
            <div class="page-header card-box">
                <div class="page-header_right">
                    <h2 class="title">Prfile</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">Home</a></li>
                        <li class="breadcrumb-item">Profile</li>
                    </ul>
                </div>
            </div>

            <div class="profile_info-user flex">

                <div class="left-side card-box">
                    <div class="image">
                        <img class="img-user" src="https://placehold.co/60x60" alt="">
                    </div>
                    <h2 class="username">{{$user->username}}</h2>
                </div>

                 <div class="right-side card-box">
                    <div class="tabs">
                        <div class="header-tab">
                            <button tab-name="personal-detalse" class="tab-btn active">Personal detalse</button>
                            <button tab-name="update-password" class="tab-btn">Update password</button>
                            <button tab-name="social-links" class="tab-btn">Social Links</button>
                        </div>
                        <div class="tabs-content">
                            <div tab-details-content="tab-update-password" class="tab">
                                <h2 class="tab-title">Update Password</h2>
                                <div class="tab-content">
                                    <form id="updatePasswordForm" method="POST" action="{{route('admin.update_password_form.submit')}}">
                                        @CSRF
                                        <div class="form-group">
                                            <label class="label" for="">Current password</label>
                                            <input type="text" name="current_password" placeholder="Current password">
                                            <div id="msg-input-current_password" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group @error('new_password') has-danger @enderror">
                                            <label class="label" for="">New password</label>
                                            <input type="text" name="new_password" placeholder="New password">
                                            <div id="msg-input-new_password" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group @error('new_password_confirmation') has-danger @enderror">
                                            <label class="label" for="">Confirm New Password</label>
                                            <input type="text" name="new_password_confirmation" placeholder="Confirm New Password">
                                            <div id="msg-input-new_password_confirmation" class="feedback-input error-message"> </div>
                                        </div>

                    
                                        <button type="submit" class="btn btn-primary">ارسال</button>
                                    </form>
                                </div>
                            </div>

                            <div tab-details-content="tab-personal-detalse" class="tab">
                                <h2 class="tab-title">Personal Detalse</h2>
                                <div class="tab-content">
                                    <form id="personalDetailsForm" method="POST" action="{{route('admin.personal_details.submit')}}">
                                        @CSRF
                                        <div class="form-group">
                                            <label class="label" for="">Your name</label>
                                            <input type="text" name="name" placeholder="Your name" value="{{$user->name}}">
                                            <div id="msg-input-name" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label" for="">Username</label>
                                            <input type="text" name="username" placeholder="Username" value="{{$user->username}}">
                                            <div id="msg-input-username" class="feedback-input error-message"></div>
                                        </div>

                                         <div class="form-group">
                                            <label class="label" for="">Email</label>
                                            <input type="text" name="email" placeholder="Email" value="{{$user->email}}">
                                            <div id="msg-input-email" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label" for="">Bio</label>
                                            <textarea class="form-controll" name="bio" placeholder="Bio" value="{{$user->bio}}">

                                            </textarea>
                                            <div id="msg-input-bio" class="feedback-input error-message"></div>
                                        </div>
                                        

                    
                                        <button type="submit" class="btn btn-primary">ارسال</button>
                                    </form>
                                </div>
                            </div>

                             <div tab-details-content="tab-social-links" class="tab">
                                <h2 class="tab-title">Social links</h2>
                                <div class="tab-content">
                                    <form id="socialLinksUserForm" method="POST" action="{{route('admin.social_links_user.submit')}}">
                                        @CSRF
                                        <div class="form-group">
                                            <label class="label icon" for=""><i class="bx bxl-facebook"></i> Facebook</label>
                                            <input type="text" name="facebook_url" placeholder="Facebook" value="{{$social_links->facebook_url ?? ''}}">
                                            <div id="msg-input-facebook_url" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label icon" for=""><i class="bx bxl-instagram"></i> Instagram</label>
                                            <input type="text" name="instagram_url" placeholder="Instagram" value="{{$social_links->instagram_url ?? ''}}">
                                            <div id="msg-input-instagram_url" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label icon" for=""><i class="bx bxl-youtube"></i> Youtube</label>
                                            <input type="text" name="youtube_url" placeholder="youtube" value="{{$social_links->youtube_url ?? ''}}">
                                            <div id="msg-input-youtube_url" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label icon" for=""><i class="bx bxl-linkedin"></i> Linkedin</label>
                                            <input type="text" name="linkedin_url" placeholder="Linkedin" value="{{$social_links->linkedin_url ?? ''}}">
                                            <div id="msg-input-linkedin_url" class="feedback-input error-message"></div>
                                        </div>

                                        <div class="form-group">
                                            <label class="label icon" for=""><i class="bx bx-x"></i></label>
                                            <input type="text" name="x_com_url" placeholder="X" value="{{$social_links->x_com_url ?? ''}}">
                                            <div id="msg-input-x_com_url" class="feedback-input error-message"></div>
                                        </div>
                    
                                        <button type="submit" class="btn btn-primary">ارسال</button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script>
        ajaxForm('updatePasswordForm', function (result) {
            // const msg = document.getElementById('msg');

            if(result.data.status === 'success') {
                showTopMessage(result.data.message, {
                    type: 'success',
                    position: 'top center'
                });
                return;
            }
            if(result.data.status === 'error') {
                showTopMessage(result.data.message, {
                    type: 'error',
                });
                return;
            }
            
        });

        ajaxForm('personalDetailsForm', function (result) {
            // const msg = document.getElementById('msg');

            if(result.data.status === 'success') {
                showTopMessage(result.data.message, {
                    type: 'success',
                    position: 'bottom right'
                });
                return;
            }
            if(result.data.status === 'error') {
                showTopMessage(result.data.message, {
                    type: 'error',
                });
                return;
            }
        });

        ajaxForm('socialLinksUserForm', function (result) {
            // const msg = document.getElementById('msg');

            if(result.data.status === 'success') {
                showTopMessage(result.data.message, {
                    type: 'success',
                    position: 'bottom right'
                });
                return;
            }
            if(result.data.status === 'error') {
                showTopMessage(result.data.message, {
                    type: 'error',
                });
                return;
            }
        });

    </script>
@endpush