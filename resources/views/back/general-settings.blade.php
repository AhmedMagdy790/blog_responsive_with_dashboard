@extends('layouts.admin')

@section('content')

    <div class="container">
        <div class="content-page">
            <div class="page-header card-box">
                <div class="page-header_right">
                    <h2 class="title">General Settings</h2>
                </div>
                <div class="page-header_left"></div>
            </div>
            
            <div class="general-settings">
                <div class="card-box">
                   {{-- <form id="settings_site_images_form" method="POST" action="{{route('admin.settings_site.submit')}}"> --}}
                       <div class="form-column form-col-2">
                           <div class="form-group">
                               <div class="preview-image">
                                    <label class="label" for="">Site logo</label>
                                   <div class="image">
                                       <input id="input_site_logo" type="file" name="site_logo" placeholder="Site logo" value="{{$setting->site_logo ?? ''}}">
                                      
     
                                       <img id="preview-image-site_logo" src="{{asset('/images/dashboard/'. $setting->site_logo ?? '')}}" alt="">
                                   </div>
                               </div>
                            </div>
                            
                           <div class="form-group">
                               <div class="preview-image">
                                    <label class="label" for="">Site Favicon</label>    
                                   <div class="image">
                                    
                                       <input type="file" name="site_favicon" placeholder="Site Favicon" value="{{$setting->site_favicon ?? ''}}">

                                       <img id="preview-image-site_favicon" src="{{asset('/images/dashboard/'. $setting->site_favicon ?? '')}}" alt="">
                                   </div>
                               </div>

                           </div>
    
                       </div>
    
                   {{-- </form> --}}
               </div>
    
               <div class="card-box">
                   <form ajax-submit='true' id="settings_site_form" method="POST" action="{{route('admin.settings_site.submit')}}">
                        @csrf
                       <div class="form-column form-col-2">
                           <div class="form-group">
                               <label class="label" for="">Site title</label>
                               <input type="text" name="site_title" placeholder="Site Title" value="{{$setting->site_title ?? ''}}">
                               <div id="msg-input-site_title" class="feedback-input error-message"></div>
                           </div>
       
                           <div class="form-group">
                               <label class="label" for="">Site email</label>
                               <input type="email" name="site_email" placeholder="placeholder" value="{{$setting->site_email ?? ''}}">
                               <div id="msg-input-site_email" class="feedback-input error-message"></div>
                           </div>
                       </div>
    
                       <div class="form-column form-col-2">
                           <div class="form-group">
                               <label class="label" for="">Phone</label>
                               <input type="text" name="site_phone" placeholder="Site phone" value="{{$setting->site_phone ?? ''}}">
                               <div id="msg-input-site_phone" class="feedback-input error-message"></div>
                           </div>
       
                       </div>
                       <div class="form-group">
                           <label class="label" for="">Site meta key</label>
                           <input class="tags" type="text" name="site_meta_keywords" placeholder="" value='{{$setting->site_meta_keywords ?? ''}}'>
                           {{-- <div class="tags-input">
                           </div> --}}
                           <div id="msg-input-site_meta_keywords" class="feedback-input error-message"></div>
                       </div>
    
                       <div class="form-group">
                           <label class="label" for="">Site meta description</label>
                           <textarea name="site_meta_description" placeholder="Site meta description" value="{{$setting->site_meta_description ?? ''}}">{{$setting->site_meta_description ?? ''}}</textarea>
                           <div id="msg-input-bio" class="feedback-input error-message"></div>
                       </div>
    
                       <button type="submit" class="btn btn-primary">ارسال</button>
    
                   </form>
               </div>
            </div>

        </div>
    </div>

@endsection


@push('scripts')

    <script>


        cropperImageUpload('input[name="site_logo"]', {
            action: "{{route('admin.upload_image_logo_favicon.submit')}}",
            previewImage: '#preview-image-site_logo',
            aspectRatio: 4 / 1,
            width: 200,
            height: 50
        });

        cropperImageUpload('input[name="site_favicon"]', {
            action: "{{route('admin.upload_image_logo_favicon.submit')}}",
            previewImage: '#preview-image-site_favicon',
            aspectRatio: 4 / 1,
            width: 200,
            height: 50
        });



    </script>
@endpush
