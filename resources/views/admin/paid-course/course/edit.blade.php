@extends('admin.layout.master')

@section('title','Edit Paid Course')

@section('content')

<div class="container-fluid">

    <form action="{{ route('paid.course.update',$course->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="card shadow">

            <div class="card-header bg-warning">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">

                        Edit Paid Course

                    </h4>

                    <a href="{{ route('paid.course.index') }}"
                       class="btn btn-dark">

                        <i class="fa fa-arrow-left"></i>

                        Back

                    </a>

                </div>

            </div>

            <div class="card-body">

                @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

                @endif

                <div class="row">
                    <div class="col-md-4 mb-3">

<label class="form-label">

Course Category

</label>

<select
name="category_id"
class="form-control">

@foreach($categories as $category)

<option
value="{{ $category->id }}"
{{ $course->category_id==$category->id?'selected':'' }}>

{{ $category->name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">

Course Type

</label>

<select
name="type_id"
class="form-control">

@foreach($types as $type)

<option
value="{{ $type->id }}"
{{ $course->type_id==$type->id?'selected':'' }}>

{{ $type->name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-4 mb-3">

<label>

Course Mode

</label>

<select
name="course_mode"
class="form-control">

<option
value="online"
{{ $course->course_mode=='online'?'selected':'' }}>

Online

</option>

<option
value="offline"
{{ $course->course_mode=='offline'?'selected':'' }}>

Offline

</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>

Course Heading

</label>

<input
type="text"
name="course_heading"
class="form-control"
value="{{ $course->course_heading }}">

</div>

<div class="col-md-6 mb-3">

<label>

Course Slogan

</label>

<input
type="text"
name="course_slogan"
class="form-control"
value="{{ $course->course_slogan }}">

</div>

<div class="col-md-6 mb-3">

<label>

Mentor

</label>

<select
name="mentor_id"
class="form-control">

@foreach($mentors as $mentor)

<option
value="{{ $mentor->id }}"
{{ $course->mentor_id==$mentor->id?'selected':'' }}>

{{ $mentor->name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-3 mb-3">

<label>

Duration

</label>

<input
type="text"
name="duration"
class="form-control"
value="{{ $course->duration }}">

</div>

<div class="col-md-3 mb-3">

<label>

Student Seat

</label>

<input
type="number"
name="student_seat"
class="form-control"
value="{{ $course->student_seat }}">

</div>
{{-- ========================================= --}}
{{-- Course Fee --}}
{{-- ========================================= --}}

<div class="col-md-3 mb-3">

    <label class="form-label">

        Course Fee

    </label>

    <input
        type="number"
        id="course_fee"
        name="course_fee"
        class="form-control"
        value="{{ $course->course_fee }}">

</div>



{{-- ========================================= --}}
{{-- Discount Amount --}}
{{-- ========================================= --}}

<div class="col-md-3 mb-3">

    <label class="form-label">

        Discount Amount

    </label>

    <input
        type="number"
        id="discount_amount"
        name="discount_amount"
        class="form-control"
        value="{{ $course->discount_amount }}">

</div>



{{-- ========================================= --}}
{{-- Discount Percentage --}}
{{-- ========================================= --}}

<div class="col-md-3 mb-3">

    <label class="form-label">

        Discount %

    </label>

    <input
        type="text"
        id="discount_percentage"
        class="form-control"
        value="{{ $course->discount_percentage }}"
        readonly>

</div>



{{-- ========================================= --}}
{{-- Final Fee --}}
{{-- ========================================= --}}

<div class="col-md-3 mb-3">

    <label class="form-label">

        Final Fee

    </label>

    <input
        type="text"
        id="final_fee"
        class="form-control"
        value="{{ $course->final_fee }}"
        readonly>

</div>



{{-- ========================================= --}}
{{-- Language --}}
{{-- ========================================= --}}

<div class="col-md-4 mb-3">

    <label class="form-label">

        Language

    </label>

    <select
        name="language"
        class="form-control">

        <option
            value="Bangla"
            {{ $course->language=='Bangla'?'selected':'' }}>

            Bangla

        </option>

        <option
            value="English"
            {{ $course->language=='English'?'selected':'' }}>

            English

        </option>

        <option
            value="Bangla & English"
            {{ $course->language=='Bangla & English'?'selected':'' }}>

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

    <select
        name="course_level"
        class="form-control">

        <option
            value="Beginner"
            {{ $course->course_level=='Beginner'?'selected':'' }}>

            Beginner

        </option>

        <option
            value="Intermediate"
            {{ $course->course_level=='Intermediate'?'selected':'' }}>

            Intermediate

        </option>

        <option
            value="Advanced"
            {{ $course->course_level=='Advanced'?'selected':'' }}>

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

    <select
        name="status"
        class="form-control">

        <option
            value="1"
            {{ $course->status==1?'selected':'' }}>

            Active

        </option>

        <option
            value="0"
            {{ $course->status==0?'selected':'' }}>

            Inactive

        </option>

    </select>

</div>



{{-- ========================================= --}}
{{-- Promo Video --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Promo Video Link

    </label>

    <input
        type="text"
        name="promo_video"
        class="form-control"
        value="{{ $course->promo_video }}">

</div>



{{-- ========================================= --}}
{{-- Banner --}}
{{-- ========================================= --}}

<div class="col-md-6 mb-4">

    <label class="form-label">

        Course Banner

    </label>

    <input
        type="file"
        name="banner"
        id="banner"
        class="form-control">

    @if($course->banner)

    <div class="mt-3">

        <img
            src="{{ asset('uploads/paid-course/banner/'.$course->banner) }}"
            width="250"
            class="img-thumbnail">

    </div>

    @endif

</div>



{{-- ========================================= --}}
{{-- Thumbnail --}}
{{-- ========================================= --}}

<div class="col-md-6 mb-4">

    <label class="form-label">

        Thumbnail

    </label>

    <input
        type="file"
        name="thumbnail"
        id="thumbnail"
        class="form-control">

    @if($course->thumbnail)

    <div class="mt-3">

        <img
            src="{{ asset('uploads/paid-course/thumbnail/'.$course->thumbnail) }}"
            width="180"
            class="img-thumbnail">

    </div>

    @endif

</div>



{{-- ========================================= --}}
{{-- PDF --}}
{{-- ========================================= --}}

<div class="col-md-6 mb-4">

    <label class="form-label">

        Course PDF

    </label>

    <input
        type="file"
        name="course_pdf"
        class="form-control">

    @if($course->course_pdf)

    <div class="mt-2">

        <a
            href="{{ asset('uploads/paid-course/pdf/'.$course->course_pdf) }}"
            target="_blank"
            class="btn btn-success">

            View PDF

        </a>

    </div>

    @endif

</div>



{{-- ========================================= --}}
{{-- Gallery --}}
{{-- ========================================= --}}

<div class="col-md-6 mb-4">

    <label class="form-label">

        Gallery Images

    </label>

    <input
        type="file"
        name="gallery[]"
        class="form-control"
        multiple>

</div>
{{-- ========================================= --}}
{{-- Course Information --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Course Information

    </label>

    <textarea
        name="course_info"
        id="course_info"
        class="form-control"
        rows="10">{{ $course->course_info }}</textarea>

</div>



{{-- ========================================= --}}
{{-- Course Syllabus --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Course Syllabus

    </label>

    <textarea
        name="course_syllabus"
        id="course_syllabus"
        class="form-control"
        rows="10">{{ $course->course_syllabus }}</textarea>

</div>



{{-- ========================================= --}}
{{-- Prerequisite --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Prerequisite

    </label>

    <textarea
        name="prerequisite"
        id="prerequisite"
        class="form-control"
        rows="8">{{ $course->prerequisite }}</textarea>

</div>



{{-- ========================================= --}}
{{-- Materials Included --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Materials Included

    </label>

    <textarea
        name="materials"
        id="materials"
        class="form-control"
        rows="8">{{ $course->materials }}</textarea>

</div>



{{-- ========================================= --}}
{{-- Why Learn --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Why Learn This Course

    </label>

    <textarea
        name="why_learn"
        id="why_learn"
        class="form-control"
        rows="8">{{ $course->why_learn }}</textarea>

</div>



{{-- ========================================= --}}
{{-- Career Opportunity --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        Career Opportunity

    </label>

    <textarea
        name="career_opportunity"
        id="career_opportunity"
        class="form-control"
        rows="8">{{ $course->career_opportunity }}</textarea>

</div>



{{-- ========================================= --}}
{{-- FAQ --}}
{{-- ========================================= --}}

<div class="col-md-12 mb-4">

    <label class="form-label">

        FAQ

    </label>

    <textarea
        name="faq"
        id="faq"
        class="form-control"
        rows="8">{{ $course->faq }}</textarea>

</div>

<hr>

<h4>

    SEO Information

</h4>

<div class="row">

    <div class="col-md-12 mb-3">

        <label>

            Meta Title

        </label>

        <input
            type="text"
            name="meta_title"
            class="form-control"
            value="{{ $course->meta_title }}">

    </div>



    <div class="col-md-12 mb-3">

        <label>

            Meta Keywords

        </label>

        <textarea
            name="meta_keywords"
            class="form-control"
            rows="3">{{ $course->meta_keywords }}</textarea>

    </div>



    <div class="col-md-12 mb-4">

        <label>

            Meta Description

        </label>

        <textarea
            name="meta_description"
            class="form-control"
            rows="5">{{ $course->meta_description }}</textarea>

    </div>

</div>

<hr>

<div class="text-end">

    <button
        class="btn btn-success btn-lg"
        type="submit">

        <i class="fa fa-save"></i>

        Update Paid Course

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

ClassicEditor.create(document.querySelector('#course_info'));
ClassicEditor.create(document.querySelector('#course_syllabus'));
ClassicEditor.create(document.querySelector('#prerequisite'));
ClassicEditor.create(document.querySelector('#materials'));
ClassicEditor.create(document.querySelector('#why_learn'));
ClassicEditor.create(document.querySelector('#career_opportunity'));
ClassicEditor.create(document.querySelector('#faq'));


/*=========================
Discount Calculation
=========================*/

const fee=document.getElementById('course_fee');

const discount=document.getElementById('discount_amount');

const finalFee=document.getElementById('final_fee');

const discountPercent=document.getElementById('discount_percentage');


function calculateFee(){

    let total=parseFloat(fee.value)||0;

    let dis=parseFloat(discount.value)||0;

    if(dis>total){

        dis=total;

        discount.value=total;

    }

    let final=total-dis;

    let percent=0;

    if(total>0){

        percent=(dis*100)/total;

    }

    finalFee.value=final.toFixed(2);

    discountPercent.value=percent.toFixed(2)+' %';

}

fee.addEventListener('keyup',calculateFee);

discount.addEventListener('keyup',calculateFee);

fee.addEventListener('change',calculateFee);

discount.addEventListener('change',calculateFee);

calculateFee();

</script>

@endsection