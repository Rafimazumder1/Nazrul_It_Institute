@extends('admin.layout.master')

@section('title', 'Add Paid Course')

@section('content')

    <div class="container-fluid">

        <form action="{{ route('paid.course.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <div class="d-flex justify-content-between">

                        <h4 class="mb-0">

                            Add Paid Course

                        </h4>

                        <a href="{{ route('paid.course.index') }}" class="btn btn-light">

                            <i class="fa fa-arrow-left"></i>

                            Back

                        </a>

                    </div>

                </div>

                <div class="card-body">
                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)
                                    <li>

                                        {{ $error }}

                                    </li>
                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <div class="row">
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Course Category

                            </label>

                            <select name="category_id" class="form-control" required>

                                <option value="">

                                    Select Category

                                </option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">

                                        {{ $category->name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>
                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Course Type

                            </label>

                            <select name="type_id" class="form-control" required>

                                <option value="">

                                    Select Type

                                </option>

                                @foreach ($types as $type)
                                    <option value="{{ $type->id }}">

                                        {{ $type->name }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Course Mode

                            </label>

                            <select name="course_mode" class="form-control">

                                <option value="Online">

                                    Online

                                </option>

                                <option value="Offline">

                                    Offline

                                </option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Course Heading

                            </label>

                            <input type="text" name="course_heading" class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Course Slogan

                            </label>

                            <input type="text" name="course_slogan" class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">

                                Mentor

                            </label>

                            <select name="mentor_id" class="form-control">

                                <option value="">

                                    Select Mentor

                                </option>

                                @foreach ($mentors as $mentor)
                                    <option value="{{ $mentor->id }}">

                                        {{ $mentor->name }}

                                        -

                                        {{ $mentor->designation }}

                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Duration

                            </label>

                            <input type="text" name="duration" class="form-control" placeholder="3 Months">

                        </div>

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Student Seat

                            </label>

                            <input type="number" name="student_seat" class="form-control">

                        </div>

                        {{-- ========================================= --}}
                        {{-- Course Fee --}}
                        {{-- ========================================= --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Course Fee (৳)

                            </label>

                            <input type="number" id="course_fee" name="course_fee" class="form-control"
                                value="{{ old('course_fee') }}" min="0" required>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Discount Amount --}}
                        {{-- ========================================= --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Discount Amount (৳)

                            </label>

                            <input type="number" id="discount_amount" name="discount_amount" class="form-control"
                                value="{{ old('discount_amount') }}" min="0">

                        </div>


                        {{-- ========================================= --}}
                        {{-- Discount Percentage --}}
                        {{-- ========================================= --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Discount %

                            </label>

                            <input type="text" id="discount_percentage" class="form-control" readonly>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Final Fee --}}
                        {{-- ========================================= --}}

                        <div class="col-md-3 mb-3">

                            <label class="form-label">

                                Final Course Fee

                            </label>

                            <input type="text" id="final_fee" class="form-control" readonly>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Language --}}
                        {{-- ========================================= --}}

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Course Language

                            </label>

                            <select name="language" class="form-control">

                                <option value="Bangla">

                                    Bangla

                                </option>

                                <option value="English">

                                    English

                                </option>

                                <option value="Bangla & English">

                                    Bangla & English

                                </option>

                            </select>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Course Level --}}
                        {{-- ========================================= --}}

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Course Level

                            </label>

                            <select name="course_level" class="form-control">

                                <option value="Beginner">

                                    Beginner

                                </option>

                                <option value="Intermediate">

                                    Intermediate

                                </option>

                                <option value="Advanced">

                                    Advanced

                                </option>

                            </select>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Status --}}
                        {{-- ========================================= --}}

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Status

                            </label>

                            <select name="status" class="form-control">

                                <option value="1">

                                    Active

                                </option>

                                <option value="0">

                                    Inactive

                                </option>

                            </select>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Promo Video --}}
                        {{-- ========================================= --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">

                                Promo Video Link (YouTube / Facebook)

                            </label>

                            <input type="text" name="promo_video" class="form-control"
                                value="{{ old('promo_video') }}" placeholder="https://www.youtube.com/watch?v=...">

                        </div>

                    </div>

                    {{-- ========================================= --}}
                    {{-- Banner Upload --}}
                    {{-- ========================================= --}}

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Course Banner

                        </label>

                        <input type="file" name="banner" id="banner" class="form-control" accept="image/*"
                            required>

                        <small class="text-muted">

                            Recommended Size : 1200 × 600 px

                        </small>

                        <div class="mt-3">

                            <img id="bannerPreview" src=""
                                style="width:100%;display:none;border-radius:10px;border:1px solid #ddd;">

                        </div>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Thumbnail Upload --}}
                    {{-- ========================================= --}}

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Course Thumbnail

                        </label>

                        <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/*"
                            required>

                        <small class="text-muted">

                            Recommended Size : 500 × 500 px

                        </small>

                        <div class="mt-3">

                            <img id="thumbnailPreview" src=""
                                style="width:220px;display:none;border-radius:10px;border:1px solid #ddd;">

                        </div>

                    </div>



                    {{-- ========================================= --}}
                    {{-- PDF Upload --}}
                    {{-- ========================================= --}}

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Course PDF / Brochure

                        </label>

                        <input type="file" name="course_pdf" class="form-control" accept=".pdf">

                        <small class="text-muted">

                            Only PDF Allowed

                        </small>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Gallery Upload --}}
                    {{-- ========================================= --}}

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Course Gallery

                        </label>

                        <input type="file" name="gallery[]" id="gallery" class="form-control" accept="image/*"
                            multiple>

                        <small class="text-muted">

                            You can select multiple images.

                        </small>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Gallery Preview --}}
                    {{-- ========================================= --}}

                    <div class="col-md-12 mb-4">

                        <div id="galleryPreview" class="row">

                        </div>

                    </div>


                    {{-- ========================================= --}}
                    {{-- Course Information --}}
                    {{-- ========================================= --}}

                    <div class="col-md-12 mb-4">

                        <label class="form-label fw-bold">

                            Course Information

                        </label>

                        <textarea name="course_info" id="course_info" rows="10" class="form-control">{{ old('course_info') }}</textarea>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Course Syllabus --}}
                    {{-- ========================================= --}}

                    <div class="col-md-12 mb-4">

                        <label class="form-label fw-bold">

                            Course Syllabus

                        </label>

                        <textarea name="course_syllabus" id="course_syllabus" rows="10" class="form-control">{{ old('course_syllabus') }}</textarea>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Prerequisite --}}
                    {{-- ========================================= --}}

                    <div class="col-md-12 mb-4">

                        <label class="form-label fw-bold">

                            Prerequisite

                        </label>

                        <textarea name="prerequisite" id="prerequisite" rows="8" class="form-control">{{ old('prerequisite') }}</textarea>

                    </div>



                    {{-- ========================================= --}}
                    {{-- Materials Included --}}
                    {{-- ========================================= --}}

                    <div class="col-md-12 mb-4">

                        <label class="form-label fw-bold">

                            Materials Included

                        </label>

                        <textarea name="materials" id="materials" rows="8" class="form-control">{{ old('materials') }}</textarea>



                    </div>

                    <hr>

                    <h4 class="mb-4">

                        Extra Information

                    </h4>

                    <div class="col-md-12 mb-4">

                        <label class="form-label">

                            Why Learn This Course

                        </label>

                        <textarea name="why_learn" id="why_learn" class="form-control" rows="8"></textarea>

                    </div>



                    <div class="col-md-12 mb-4">

                        <label class="form-label">

                            Career Opportunity

                        </label>

                        <textarea name="career_opportunity" id="career_opportunity" class="form-control" rows="8"></textarea>

                    </div>



                    <div class="col-md-12 mb-4">

                        <label class="form-label">

                            FAQ

                        </label>

                        <textarea name="faq" id="faq" class="form-control" rows="8"></textarea>

                    </div>


                    {{-- ========================================= --}}
                    {{-- SEO SECTION --}}
                    {{-- ========================================= --}}

                    <hr>

                    <h4 class="mb-4">

                        SEO Information

                    </h4>

                    <div class="row">

                        {{-- Meta Title --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">

                                Meta Title

                            </label>

                            <input type="text" name="meta_title" class="form-control"
                                value="{{ old('meta_title') }}">

                        </div>


                        {{-- Meta Keywords --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">

                                Meta Keywords

                            </label>

                            <textarea name="meta_keywords" class="form-control" rows="3">{{ old('meta_keywords') }}</textarea>

                        </div>


                        {{-- Meta Description --}}

                        <div class="col-md-12 mb-4">

                            <label class="form-label">

                                Meta Description

                            </label>

                            <textarea name="meta_description" class="form-control" rows="5">{{ old('meta_description') }}</textarea>

                        </div>

                        <hr>

                        <div class="text-end">

                            <button type="submit" class="btn btn-success btn-lg">

                                <i class="fa fa-save"></i>

                                Save Paid Course

                            </button>

                        </div>
                    </div>

                </div>

        </form>

    </div>

@endsection











@section('scripts')

    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <script>
        document.getElementById('banner').onchange = function(e) {

            let reader = new FileReader();

            reader.onload = function() {

                document.getElementById('bannerPreview').src = reader.result;

                document.getElementById('bannerPreview').style.display = 'block';

            }

            reader.readAsDataURL(e.target.files[0]);

        };



        document.getElementById('thumbnail').onchange = function(e) {

            let reader = new FileReader();

            reader.onload = function() {

                document.getElementById('thumbnailPreview').src = reader.result;

                document.getElementById('thumbnailPreview').style.display = 'block';

            }

            reader.readAsDataURL(e.target.files[0]);

        };



        document.getElementById('gallery').onchange = function(e) {

            let output = document.getElementById('galleryPreview');

            output.innerHTML = '';

            Array.from(e.target.files).forEach(function(file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    output.innerHTML += `

            <div class="col-md-2 mb-3">

                <img src="${event.target.result}"

                     class="img-fluid rounded border">

            </div>

            `;

                }

                reader.readAsDataURL(file);

            });



            ClassicEditor
                .create(document.querySelector('#course_info'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#course_syllabus'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#prerequisite'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#materials'))
                .catch(error => {
                    console.error(error);
                });


            ClassicEditor.create(document.querySelector('#why_learn'));

            ClassicEditor.create(document.querySelector('#career_opportunity'));

            ClassicEditor.create(document.querySelector('#faq'));

        };
    </script>

@endsection
