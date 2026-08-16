<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use App\Models\CourseCategory;
use App\Models\Course;
use App\Models\Certificate;
use App\Models\PaidCourse;


use App\Models\Mentor;


class HomeController extends Controller
{
    // public function home()
    // {
    //     $notices = Notice::where('status', 1)->get();

    //     return view('home', compact('notices'));
    // }

    public function home()
    {
        $notices = Notice::where('status', 1)
            ->latest()
            ->get();

        $latestNotices = Notice::where('status', 1)
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact(
            'notices',
            'latestNotices'
        ));
    }

    public function allNotices()
    {
        $notices = Notice::where('status', 1)
            ->latest()
            ->paginate(12);

        $pageTitle = 'All Notices';

        return view(
            'notices.all_notices',
            compact('notices', 'pageTitle')
        );
    }

    public function instituteNotices()
    {
        $notices = Notice::where('status', 1)
            ->where('type', 'institute')
            ->latest()
            ->paginate(12);

        $pageTitle = 'Institute Notices';

        return view(
            'notices.all_notices',
            compact('notices', 'pageTitle')
        );
    }

    public function admissionNotices()
    {
        $notices = Notice::where('status', 1)
            ->where('type', 'admission')
            ->latest()
            ->paginate(12);

        $pageTitle = 'Admission Notices';

        return view(
            'notices.all_notices',
            compact('notices', 'pageTitle')
        );
    }

    public function noticeDetails($id)
    {
        $notice = Notice::findOrFail($id);

        return view(
            'notices.notice_details',
            compact('notice')
        );
    }


    // courses dropdown
    public function courseCategory($slug)
    {
        $category = CourseCategory::where(
            'slug',
            $slug
        )->firstOrFail();

        $courses = $category
            ->courses()
            ->where('status', 1)
            ->latest()
            ->get();

        return view('courses.index', compact('category', 'courses'));
    }

    public function courseDetails($id)
    {

        $course = Course::where(
            'status',
            1
        )->findOrFail($id);

        $category = $course->category;

        return view(
            'courses.details',
            compact('course', 'category')
        );
    }



    //Paid Courses//

    /*
|--------------------------------------------------------------------------
| All Paid Courses
|--------------------------------------------------------------------------
*/

    public function paidCourses(Request $request)
    {
        // dd($request->all());

        $search = $request->search;
        $mode = $request->mode;

        $offlineCourses = PaidCourse::with(['category', 'mentor'])

            ->where('status', 1)
            ->where('course_mode', 'Offline')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('course_heading', 'LIKE', "%{$search}%")
                        ->orWhere('course_slogan', 'LIKE', "%{$search}%")
                        ->orWhere('course_mode', 'LIKE', "%{$search}%");
                });
            })

            ->when($mode === 'Offline', function ($query) {

                $query->where('course_mode', 'Offline');
            })

            ->when($mode === 'Online', function ($query) {

                $query->whereRaw('1 = 0');
            })



            ->latest()
            ->get();


        $onlineCourses = PaidCourse::with(['category', 'mentor'])
            ->where('status', 1)
            ->where('course_mode', 'Online')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('course_heading', 'LIKE', "%{$search}%")
                        ->orWhere('course_slogan', 'LIKE', "%{$search}%")
                        ->orWhere('course_mode', 'LIKE', "%{$search}%");
                });
            })

            ->when($mode === 'Online', function ($query) {

                $query->where('course_mode', 'Online');
            })

            ->when($mode === 'Offline', function ($query) {

                $query->whereRaw('1 = 0');
            })


            ->latest()
            ->get();


        return view(
            'frontend.paid-course.index',
            compact(
                'onlineCourses',
                'offlineCourses',
                'search'
            )
        );
    }


    /*
|--------------------------------------------------------------------------
| Online Courses
|--------------------------------------------------------------------------
*/

    public function onlineCourses(Request $request)
    {

        $search = $request->search;

        $courses = PaidCourse::with(['category', 'mentor'])
            ->where('status', 1)
            ->where('course_mode', 'Online')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('course_heading', 'LIKE', "%{$search}%")
                        ->orWhere('course_slogan', 'LIKE', "%{$search}%")
                        ->orWhere('course_mode', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12);

        return view(
            'frontend.paid-course.online',
            compact(
                'courses',
                'search'
            )
        );
    }


    /*
|--------------------------------------------------------------------------
| Offline Courses
|--------------------------------------------------------------------------
*/

    public function offlineCourses(Request $request)
    {
        $search = $request->search;

        $courses = PaidCourse::with(['category', 'mentor'])
            ->where('status', 1)
            ->where('course_mode', 'Offline')
            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('course_heading', 'LIKE', "%{$search}%")
                        ->orWhere('course_slogan', 'LIKE', "%{$search}%")
                        ->orWhere('course_mode', 'LIKE', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12);

        return view(
            'frontend.paid-course.offline',
            compact(
                'courses',
                'search'
            )
        );
    }



    //mentors

    public function mentor()
    {

        // ================= MENTORS =================

        $mentors = Mentor::where(
            'status',
            1
        )->latest()->get();


        // ================= CEO =================

        $ceoMentors = Mentor::where(
            'category',
            'ceo'
        )->where(
            'status',
            1
        )->latest()->get();


        // ================= DIRECTOR =================

        $directorMentors = Mentor::where(
            'category',
            'director'
        )->where(
            'status',
            1
        )->latest()->get();


        // ================= ADMIN =================

        $adminMentors = Mentor::where(
            'category',
            'admin'
        )->where(
            'status',
            1
        )->latest()->get();


        return view(
            'teacher.mentor.welcome',
            compact(

                'mentors',
                'ceoMentors',
                'directorMentors',
                'adminMentors'

            )
        );
    }



    // ================= FRONTEND PAGE =================

    public function verifyPage()
    {

        return view(
            'certificate.verify'
        );
    }

    // ================= SEARCH =================

    public function search(Request $request)
    {
        // dd($request->all());

        $certificate = Certificate::where(
            'student_id',
            $request->student_id
        )->where(
            'status',
            1
        )->first();

        if (!$certificate) {

            return back()->with(
                'error',
                'Sorry This Student-ID Is not Valid'
            );
        }


        return view(
            'certificate.verify',
            compact('certificate')
        );
    }
}
