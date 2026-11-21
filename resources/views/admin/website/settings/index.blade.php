@extends('layouts.admin')
@section('title', 'Website Settings')
@section('content')
<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header project-details-card-header py-2">
                        <div class="d-flex align-items-center">
                            <h4 class="project-details-card-header-title mb-0"><i class='bx bx-list-ul bx-tada' ></i> Settings</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('settings.update', $setting) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" class="form-control" name="company_name" placeholder="Enter Company Name" value="{{ old('company_name', $setting->company_name) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" placeholder="Enter Phone" value="{{ old('phone', $setting->phone) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter Email" value="{{ old('email', $setting->email) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label" for="whatsapp_number">WhatsApp Number</label>
                                    <input type="tel" class="form-control" id="whatsapp_number" name="whatsapp_number" placeholder="Enter WhatsApp Number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label" for="linkedin_url">LinkedIn Url</label>
                                    <input type="url" class="form-control" id="linkedin_url" name="linkedin_url" placeholder="Enter LinkedIn Url" value="{{ old('linkedin_url', $setting->linkedin_url) }}" />
                                </div>
                                <div class="col-md-8 mb-2">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" placeholder="Enter Address" value="{{ old('address', $setting->address) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Facebook Url</label>
                                    <input type="url" class="form-control" name="facebook_url" placeholder="Enter Facebook Url" value="{{ old('facebook_url', $setting->facebook_url) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Footer Text</label>
                                    <input type="text" class="form-control" name="footer_text" placeholder="Enter Footer Text" value="{{ old('footer_text', $setting->footer_text) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Office Hours</label>
                                    <input type="text" class="form-control" name="office_hours" placeholder="Enter Office Hours" value="{{ old('office_hours', $setting->office_hours) }}" />
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Youtube Url</label>
                                    <input type="url" class="form-control" name="youtube_url" placeholder="Enter Youtube Url" value="{{ old('youtube_url', $setting->youtube_url) }}" />
                                </div>
                                <div class="col-md-8 mb-2">
                                    <label class="form-label">Google Map Url</label>
                                    <textarea class="form-control" name="google_map_url" rows="3" placeholder="Enter Google Map Url">{{ old('google_map_url', $setting->google_map_url) }}</textarea>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Instagram</label>
                                    <input type="url" class="form-control" name="instagram_url" placeholder="Enter Instagram Url" value="{{ old('instagram_url', $setting->instagram_url) }}" />
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="form-label">Short Description</label>
                                    <textarea class="form-control" name="short_description" rows="1" placeholder="Enter Short Description">{{ old('short_description', $setting->short_description) }}</textarea>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Main Logo</label>
                                    <input type="file" class="form-control dropify mb-2" name="main_logo" data-show-remove="false" @if($setting->main_logo) data-default-file="{{ asset($setting->main_logo) }}" @endif>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Alternative Logo</label>
                                    <input type="file" class="form-control dropify mb-2" name="alternative_logo" data-show-remove="false" @if($setting->alternative_logo) data-default-file="{{ asset($setting->alternative_logo) }}" @endif>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Favicon</label>
                                    <input type="file" class="form-control dropify mb-2" name="favicon" data-show-remove="false" @if($setting->favicon) data-default-file="{{ asset($setting->favicon) }}" @endif>
                                </div>
                                <div class="d-flex justify-content-end mt-1">
                                    <button class="btn btn-info" type="submit">Update Setting</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
