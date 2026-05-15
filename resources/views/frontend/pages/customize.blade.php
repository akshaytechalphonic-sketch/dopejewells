@extends('frontend.layouts.app')

@section('title', 'Customize Your Own - DOPE JEWELLS')

@section('content')
    <div class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white p-5 shadow-sm rounded-0">
                        <h2 class="font-serif fw-bold mb-4 border-bottom pb-3">Customize Your Own</h2>

                        <form action="{{ route('frontend.inquiry.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="customization">

                            <div class="row g-4">
                                <!-- Name & Email -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase">Name*</label>
                                    <input type="text" name="name"
                                        class="form-control rounded-0 border-light bg-light py-2" placeholder="Name"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase">Email*</label>
                                    <input type="email" name="email"
                                        class="form-control rounded-0 border-light bg-light py-2" placeholder="Email"
                                        required>
                                </div>

                                <!-- Phone -->
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-uppercase">Phone Number (Add Whatsapp
                                        Number)*</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-light rounded-0 px-3">
                                            <select class="form-select" id="countryCode" style="max-width:120px;">
                                                
                                                @foreach ($country as $item)
                                                <option value="{{$item->phone_code}}" >{{$item->iso_code}} {{$item->phone_code}}</option>
                                                @endforeach
                                                
                                            </select>
                                        </span>
                                        <input type="text" name="phone"
                                            class="form-control rounded-0 border-light bg-light py-2"
                                            placeholder="Phone Number" required>
                                    </div>
                                </div>

                                <!-- Jewelry Type -->
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-uppercase d-block mb-3">Jewelry Type
                                        (Multiple Options)*</label>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Wedding/Engagement Ring" id="jt1">
                                                <label class="form-check-label small" for="jt1">Wedding/ Engagement
                                                    Ring</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Watch" id="jt2">
                                                <label class="form-check-label small" for="jt2">Watch</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Necklace" id="jt3">
                                                <label class="form-check-label small" for="jt3">Necklace</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Pendant" id="jt4">
                                                <label class="form-check-label small" for="jt4">Pendant</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Bracelets" id="jt5">
                                                <label class="form-check-label small" for="jt5">Bracelets</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Bangles" id="jt6">
                                                <label class="form-check-label small" for="jt6">Bangles</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Chain" id="jt7">
                                                <label class="form-check-label small" for="jt7">Chain</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Earrings" id="jt8">
                                                <label class="form-check-label small" for="jt8">Earrings</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="jewelry_type[]"
                                                    value="Grills" id="jt9">
                                                <label class="form-check-label small" for="jt9">Grills</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stone Type -->
                                <div class="col-12 mt-4">
                                    <label class="form-label small fw-bold text-uppercase d-block mb-3">Stone Type*</label>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="stone_type[]"
                                                    value="Natural Diamond" id="st1">
                                                <label class="form-check-label small" for="st1">Natural
                                                    Diamond</label>
                                            </div>
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="stone_type[]"
                                                    value="Gemstones" id="st2">
                                                <label class="form-check-label small" for="st2">Gemstones</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="stone_type[]"
                                                    value="Lab Grown Diamond" id="st3">
                                                <label class="form-check-label small" for="st3">Lab Grown
                                                    Diamond</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="stone_type[]"
                                                    value="Moissanite Diamond" id="st4">
                                                <label class="form-check-label small" for="st4">Moissanite
                                                    Diamond</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Budget -->
                                <div class="col-12 mt-4">
                                    <label class="form-label small fw-bold text-uppercase">What's Your Budget?*</label>
                                    <select name="budget" class="form-select rounded-0 border-light bg-light py-2"
                                        required>
                                        <option value="" disabled selected>Please select</option>
                                        <option value="Under $1,000">Under $1,000</option>
                                        <option value="$1,000 - $5,000">$1,000 - $5,000</option>
                                        <option value="$5,000 - $10,000">$5,000 - $10,000</option>
                                        <option value="$10,000+">$10,000+</option>
                                    </select>
                                </div>

                                <!-- Metal Type -->
                                <div class="col-12 mt-4">
                                    <label class="form-label small fw-bold text-uppercase">Metal Type*</label>
                                    <select name="metal_type" class="form-select rounded-0 border-light bg-light py-2"
                                        required>
                                        <option value="" disabled selected>Please select</option>
                                        <option value="14K Yellow Gold">14K Yellow Gold</option>
                                        <option value="14K White Gold">14K White Gold</option>
                                        <option value="14K Rose Gold">14K Rose Gold</option>
                                        <option value="18K Yellow Gold">18K Yellow Gold</option>
                                        <option value="18K White Gold">18K White Gold</option>
                                        <option value="Platinum">Platinum</option>
                                    </select>
                                </div>

                                <!-- Comments -->
                                <div class="col-12 mt-4">
                                    <label class="form-label small fw-bold text-uppercase">Comments</label>
                                    <textarea name="message" class="form-control rounded-0 border-light bg-light py-2" rows="4"
                                        placeholder="Tell us something about it." required></textarea>
                                </div>

                                <!-- Reference Images -->
                                <div class="col-12 mt-4">
                                    <label class="form-label small fw-bold text-uppercase">Upload Reference Images</label>
                                    <input type="file" name="attachments[]"
                                        class="form-control rounded-0 border-light bg-light py-2" multiple>
                                </div>

                                <!-- Submit -->
                                <div class="col-12 text-center pt-4">
                                    <button type="submit"
                                        class="btn btn-dark rounded-0 px-5 py-3 fw-bold text-uppercase tracking-wider"
                                        style="background-color: #1a1a1a;">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
