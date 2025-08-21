<?php
namespace App\Controllers;

use App\Models\TestimonialsModel;
use App\Models\CoursesModel;
use App\Models\BlogModel;
use App\Models\StaffModel;
use App\Models\CommentModel;
use App\Models\EventModel;
use App\Models\GalleryImageModel;
use App\Models\DocumentsModel;
use App\Models\MessageModel;
use App\Models\PaymentModel;
use App\Models\StudentModel;
use App\Models\RequirementModel;
use App\Models\StudentPromotionModel;
use App\Models\AcademicYearModel;
use App\Models\ClassesModel;

class Publiccontroller extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);

        $this->blogModel = new BlogModel();
        $this->coursesModel = new CoursesModel();
        $this->eventModel = new EventModel();
        $this->staffModel = new StaffModel();
        $this->paymentModel = new PaymentModel();
        $this->model = new StudentModel();
        $this->requirementModel = new RequirementModel();
        $this->promotionModel = new StudentPromotionModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->classesModel = new ClassesModel();
    }

    // HOME PAGE METHOD
    public function index()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Home',
            'description' => 'Welcome to Christiana Bedell Preparatory School in Liberia, fostering academic excellence, vocational skills, and community responsibility since 2001.',
            'keywords' => 'Christiana Bedell Preparatory School, Liberia, education, vocational training, pre-school, junior high, community school',
            'image' => base_url('public_assets/img/home-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Home',
            'og_description' => 'Discover Christiana Bedell Preparatory School, a beacon of education and vocational training in Liberia, empowering students since 2001.',
            'og_image' => base_url('public_assets/img/home-banner.jpg'),
            'og_url' => base_url(),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $data['academicYears'] = $this->academicYearModel->findAll();
        $data['classes'] = $this->classesModel->findAll();
        $data['latest_news'] = $this->blogModel->orderBy('id', 'desc')->findAll(5);
        $data['latest_testimonials'] = (new TestimonialsModel())->orderBy('id', 'desc')->findAll(5);
        $data['feature_courses'] = $this->coursesModel->orderBy('courseId', 'desc')->findAll(5);
        $data['upcoming_events'] = $this->eventModel
            ->where('eventDate >=', date('Y-m-d'))
            ->orderBy('eventDate', 'asc')
            ->findAll(4);
        $data['staff'] = $this->staffModel->orderBy('id', 'asc')->findAll(5);

        return view('public/index', $data);
    }

    // ABOUT/HISTORY METHOD
    public function about()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | About',
            'description' => 'Learn about Christiana Bedell Preparatory School, founded in 2001 to provide quality education and vocational training in Liberia.',
            'keywords' => 'Christiana Bedell Preparatory School, Liberia, school history, vocational education, community development',
            'image' => base_url('public_assets/img/aboutus-home.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | About',
            'og_description' => 'Explore the history of Christiana Bedell Preparatory School, dedicated to education and empowerment in Liberia since 2001.',
            'og_image' => base_url('public_assets/img/aboutus-home.jpg'),
            'og_url' => base_url('about'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $data['gallery_images'] = (new GalleryImageModel())->orderBy('galImgId', 'desc')->findAll(4);
        $data['administrative_staff'] = $this->staffModel->where('posCAtegory', 'Administrative')->orderBy('id', 'desc')->findAll();

        return view('public/about', $data);
    }

    // GALLERY METHOD
    public function gallery()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Gallery',
            'description' => 'View vibrant moments from Christiana Bedell Preparatory School, showcasing student activities, events, and vocational training.',
            'keywords' => 'Christiana Bedell Preparatory School, gallery, student activities, Liberia, school events',
            'image' => base_url('public_assets/img/gallery-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Gallery',
            'og_description' => 'Explore our gallery of student life, events, and vocational programs at Christiana Bedell Preparatory School.',
            'og_image' => base_url('public_assets/img/gallery-banner.jpg'),
            'og_url' => base_url('gallery'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $galleryModel = new GalleryImageModel();
        $data['gallery_images'] = $galleryModel->orderBy('galImgId', 'desc')->paginate(12);
        $data['pager'] = $galleryModel->pager;

        return view('public/gallery', $data);
    }

    // ADMISSIONS METHOD
    public function admissions()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Admissions',
            'description' => 'Join Christiana Bedell Preparatory School. Learn about our admission process, requirements, and vocational programs for pre-school to grade 9.',
            'keywords' => 'Christiana Bedell Preparatory School, admissions, Liberia, school enrollment, vocational training',
            'image' => base_url('public_assets/img/admissions-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Admissions',
            'og_description' => 'Discover how to enroll at Christiana Bedell Preparatory School, offering quality education and vocational training in Liberia.',
            'og_image' => base_url('public_assets/img/admissions-banner.jpg'),
            'og_url' => base_url('admissions'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        return view('public/admissions', $data);
    }

    // DOCUMENTS METHOD
    public function documents()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Documents',
            'description' => 'Access official documents, forms, and policies from Christiana Bedell Preparatory School, available in PDF format.',
            'keywords' => 'Christiana Bedell Preparatory School, documents, school policies, Liberia, downloadable forms',
            'image' => base_url('public_assets/img/documents-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Documents',
            'og_description' => 'Download forms, policies, and resources from Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/documents-banner.jpg'),
            'og_url' => base_url('documents'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $DocumentsModel = new DocumentsModel();
        $data['documents'] = $DocumentsModel->where('docAccessbility', 1)->orderBy('docId', 'desc')->paginate(24);
        $data['pager'] = $DocumentsModel->pager;

        return view('public/documents', $data);
    }

    // STAFF METHOD
    public function staff()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Staff',
            'description' => 'Meet the dedicated staff of Christiana Bedell Preparatory School, committed to academic and vocational excellence.',
            'keywords' => 'Christiana Bedell Preparatory School, staff, teachers, Liberia, vocational instructors',
            'image' => base_url('public_assets/img/staff-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Staff',
            'og_description' => 'Learn about our passionate educators and vocational instructors at Christiana Bedell Preparatory School.',
            'og_image' => base_url('public_assets/img/staff-banner.jpg'),
            'og_url' => base_url('staff'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $staffModel = new StaffModel();
        $DocumentsModel = new DocumentsModel();
        $data['staff'] = $staffModel->orderBy('id', 'asc')->paginate(12);
        $data['pager'] = $staffModel->pager;
        $data['latest_documents'] = $DocumentsModel->where('docAccessbility', 1)->orderBy('docId', 'desc')->findAll(10);

        return view('public/list_staff', $data);
    }

    // EVENTS METHOD
    public function events()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Events',
            'description' => 'Stay updated with events at Christiana Bedell Preparatory School, from academic milestones to community activities.',
            'keywords' => 'Christiana Bedell Preparatory School, events, Liberia, school activities, community engagement',
            'image' => base_url('public_assets/img/events-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Events',
            'og_description' => 'Explore upcoming events and activities at Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/events-banner.jpg'),
            'og_url' => base_url('events'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $eventModel = new EventModel();
        $data['upcoming_events'] = $eventModel->where('eventDate >=', date('Y-m-d'))
            ->orderBy('eventDate', 'asc')
            ->paginate(8);
        $data['pager'] = $eventModel->pager;

        return view('public/events', $data);
    }

    // MESSAGE SUBMISSION METHOD
    public function receive_messages()
    {
        helper(['form']);
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'subject' => 'permit_empty|max_length[150]',
            'message' => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/')->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new MessageModel();
        $model->save([
            'name' => esc($this->request->getPost('name')),
            'email' => $this->request->getPost('email'),
            'subject' => esc($this->request->getPost('subject')),
            'is_viewed' => 0,
            'message' => esc($this->request->getPost('message'))
        ]);

        return redirect()->to('/')->with('success', 'Your message has been sent successfully!');
    }

    // COURSES (EXTRA-CURRICULAR ACTIVITIES) METHOD
    public function list_courses()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Courses',
            'description' => 'Explore vocational and extracurricular courses at Christiana Bedell Preparatory School, including catering, mechanics, and computer training.',
            'keywords' => 'Christiana Bedell Preparatory School, vocational courses, extracurricular activities, Liberia, skill training',
            'image' => base_url('public_assets/img/courses-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Courses',
            'og_description' => 'Discover our vocational and extracurricular programs at Christiana Bedell Preparatory School, empowering students with practical skills.',
            'og_image' => base_url('public_assets/img/courses-banner.jpg'),
            'og_url' => base_url('courses'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $coursesModel = new CoursesModel();
        $newsModel = new BlogModel();
        $perPage = 10;
        $data['aall_courses'] = $coursesModel->paginate($perPage);
        $data['pager'] = $coursesModel->pager;
        $data['courses_count_by_categories'] = $coursesModel
            ->select('courseCategory, courseTitle, COUNT(*) as count')
            ->groupBy('courseCategory')
            ->findAll();
        $data['latest_news'] = $newsModel
            ->orderBy('createdAt', 'DESC')
            ->limit(3)
            ->findAll();

        return view('public/list_courses', $data);
    }

    // COURSE DETAIL METHOD
    public function view_course($courseId)
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Course Detail',
            'description' => 'Learn more about our vocational and extracurricular courses at Christiana Bedell Preparatory School, designed for student empowerment.',
            'keywords' => 'Christiana Bedell Preparatory School, course details, vocational training, Liberia, extracurricular programs',
            'image' => base_url('public_assets/img/course-detail-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Course Detail',
            'og_description' => 'Explore details of our vocational and extracurricular courses at Christiana Bedell Preparatory School.',
            'og_image' => base_url('public_assets/img/course-detail-banner.jpg'),
            'og_url' => base_url('courses/' . $courseId),
            'og_type' => 'article',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $coursesModel = new CoursesModel();
        $newsModel = new BlogModel();
        $data['course'] = $coursesModel->find($courseId);

        if (!$data['course']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Course with ID $courseId not found.");
        }

        $data['courses_count_by_categories'] = $coursesModel
            ->select('courseCategory, courseTitle, COUNT(*) as count')
            ->groupBy('courseCategory')
            ->findAll();
        $data['latest_news'] = $newsModel
            ->orderBy('createdAt', 'DESC')
            ->limit(3)
            ->findAll();
        $data['related_courses'] = $coursesModel
            ->where('courseCategory', $data['course']['courseCategory'])
            ->where('courseId !=', $courseId)
            ->orderBy('courseCreatedAt', 'DESC')
            ->limit(5)
            ->findAll();

        return view('public/view_course', $data);
    }

    // NEWS LIST METHOD
    public function list_news()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | News',
            'description' => 'Stay informed with the latest news from Christiana Bedell Preparatory School, covering events, achievements, and community updates.',
            'keywords' => 'Christiana Bedell Preparatory School, news, Liberia, school updates, community news',
            'image' => base_url('public_assets/img/news-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | News',
            'og_description' => 'Read the latest news and updates from Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/news-banner.jpg'),
            'og_url' => base_url('news'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $perPage = 10;
        $page = $this->request->getVar('page') ?? 1;
        $data['news_list'] = $this->blogModel
            ->orderBy('createdAt', 'DESC')
            ->paginate($perPage, 'news', $page);
        $data['pager'] = $this->blogModel->pager;
        $data['feature_courses'] = $this->coursesModel->orderBy('courseId', 'DESC')->findAll(3);
        $data['news_count_by_categories'] = $this->blogModel
            ->select('category, COUNT(*) as count')
            ->groupBy('category')
            ->findAll();
        $data['upcoming_events'] = $this->eventModel
            ->where('eventDate >=', date('Y-m-d'))
            ->orderBy('eventDate', 'asc')
            ->findAll(2);

        return view('public/list_news', $data);
    }

    // SINGLE NEWS METHOD
    public function view_news($id)
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | News Detail',
            'description' => 'Read detailed news updates from Christiana Bedell Preparatory School, highlighting student achievements and community events.',
            'keywords' => 'Christiana Bedell Preparatory School, news detail, Liberia, school news, community updates',
            'image' => base_url('public_assets/img/news-detail-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | News Detail',
            'og_description' => 'Dive into the latest news story from Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/news-detail-banner.jpg'),
            'og_url' => base_url('news/' . $id),
            'og_type' => 'article',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $data['news'] = $this->blogModel->find($id);

        if (!$data['news']) {
            return redirect()->to('/news')->with('error', 'News not found.');
        }

        $data['feature_courses'] = $this->coursesModel->orderBy('courseId', 'DESC')->findAll(3);
        $data['latest_news'] = $this->blogModel
            ->orderBy('createdAt', 'DESC')
            ->limit(5)
            ->findAll();
        $data['news_count_by_categories'] = $this->blogModel
            ->select('category, COUNT(*) as count')
            ->groupBy('category')
            ->findAll();
        $data['upcoming_events'] = $this->eventModel
            ->where('eventDate >=', date('Y-m-d'))
            ->orderBy('eventDate', 'asc')
            ->findAll(2);

        return view('public/view_news', $data);
    }

    // VERIFY RECEIPT METHOD
    public function verify_receipt()
    {
        $referenceCode = $this->request->getGet('rfc');
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Verify Receipt',
            'description' => 'Verify student payment receipts at Christiana Bedell Preparatory School using the student reference code.',
            'keywords' => 'Christiana Bedell Preparatory School, verify receipt, student payments, Liberia, school fees',
            'image' => base_url('public_assets/img/receipt-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Verify Receipt',
            'og_description' => 'Check payment status for students at Christiana Bedell Preparatory School using their reference code.',
            'og_image' => base_url('public_assets/img/receipt-banner.jpg'),
            'og_url' => base_url('verify-receipt'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $file_to_show = 'verify_receipt';

        if (!empty($referenceCode)) {
            if (preg_match('/^[A-Za-z0-9]{2}-[A-Za-z0-9]{8}$/', $referenceCode)) {
                $student = $this->model->where('studentRefId', $referenceCode)
                    ->join('team', 'team.id = students_table.studCreatedBy')
                    ->join('gradeclasses', 'gradeclasses.classId = students_table.studClass')
                    ->join('academicyeartable', 'academicyeartable.academicYearId = students_table.studAcademicYear')
                    ->first();

                if (empty($student)) {
                    $data['errorMsg'] = "Sorry. No student in our system has that reference ID. Please try again.";
                } else {
                    $data['studentDetail'] = $student;
                    $data['paymentLog'] = $this->paymentModel
                        ->select('students_table.*, team.fullName, payments.*, requirementstable.*')
                        ->join('team', 'team.id = payments.pmtRecBy')
                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                        ->join('students_table', "students_table.studentId = payments.pmtStudId")
                        ->where("students_table.studentRefId", $referenceCode)
                        ->findAll();
                    $data['paymentSummary'] = $this->paymentModel
                        ->select('payments.*, requirementstable.reqName, requirementstable.reqCost, requirementstable.reqCurrency, SUM(payments.pmtAmt) AS totalPaid')
                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                        ->join('students_table', "students_table.studentId = payments.pmtStudId")
                        ->where("students_table.studentRefId", $referenceCode)
                        ->groupBy('payments.pmtReqId')
                        ->findAll();
                    $data['totalMtToPayLRD'] = $this->requirementModel
                        ->where('reqYear', $student['studAcademicYear'])
                        ->where('requirementType', $student['studEnrolCategory'])
                        ->where('reqClassId', $student['studClass'])
                        ->where('requirementstable.reqCurrency', 'LRD')
                        ->findAll();
                    $data['totalMtToPayUSD'] = $this->requirementModel
                        ->where('reqYear', $student['studAcademicYear'])
                        ->where('requirementType', $student['studEnrolCategory'])
                        ->where('reqClassId', $student['studClass'])
                        ->where('requirementstable.reqCurrency', 'USD')
                        ->findAll();

                    if (!empty($data['paymentLog'])) {
                        $file_to_show = 'student_public_payment';
                    }
                }
            } else {
                $data['errorMsg'] = "❌ Invalid format. Code must look like this: <strong>25-45A53D2B</strong> (2 characters, a dash, then 8 characters).";
            }
        }

        return view('public/' . $file_to_show, $data);
    }

    // THE FOUNDER METHOD
    public function the_founder()
    {
        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | The Founder',
            'description' => 'Learn about the founder of Christiana Bedell Preparatory School, whose vision and dedication have shaped the institution.',
            'keywords' => 'Christiana Bedell Preparatory School, founder, Liberia, school history, visionary leader',
            'image' => base_url('public_assets/img/founder-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | The Founder',
            'og_description' => 'Discover the inspiring story of the founder of Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/founder-banner.jpg'),
            'og_url' => base_url('the-founder'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        $data['founder_details'] = [
            'name' => 'Christiana Bedell',
            'bio' => 'Christiana Bedell is the visionary founder of Christiana Bedell Preparatory School. With a passion for education and community development, she established the school in 2001 to provide quality education and vocational training to students in Liberia.',
            'image' => base_url('public_assets/img/founder.jpg')
        ];

        return view('public/the_founder', $data);
    }

    // PROMOTION LIST METHOD
    public function public_promotion_list()
    {
        $academic_year_id = $this->request->getPost('academic_year_id');
        $class_id = $this->request->getPost('class_id');

        $data = [];
        $data['meta'] = [
            'title' => 'Christiana Bedell Preparatory School | Promotion List',
            'description' => 'View student promotion lists for specific classes and academic years at Christiana Bedell Preparatory School.',
            'keywords' => 'Christiana Bedell Preparatory School, student promotion, Liberia, academic records, class promotion',
            'image' => base_url('public_assets/img/promotion-banner.jpg'),
            'og_title' => 'Christiana Bedell Preparatory School | Promotion List',
            'og_description' => 'Check student promotion records for classes at Christiana Bedell Preparatory School in Liberia.',
            'og_image' => base_url('public_assets/img/promotion-banner.jpg'),
            'og_url' => base_url('promotion-list'),
            'og_type' => 'website',
            'og_site_name' => 'Christiana Bedell Preparatory School',
            'og_locale' => 'en_US'
        ];

        if (empty($academic_year_id) || empty($class_id)) {
            return redirect()->back()->with('error', 'Both academic year and class details are required.')->withInput();
        }

        if (!is_numeric($academic_year_id)) {
            return redirect()->back()->with('error', 'Invalid academic year ID.')->withInput();
        }

        if (!is_numeric($class_id)) {
            return redirect()->back()->with('error', 'Invalid class details.')->withInput();
        }

        $data['academic_year'] = $this->academicYearModel->find($academic_year_id);
        $data['classes_detail'] = $this->classesModel->find($class_id);

        if (empty($data['academic_year']) || empty($data['classes_detail'])) {
            return redirect()->back()->with('error', 'Class or Academic year does not match any record in our database, try again');
        }

        $data['promotion_list'] = $this->promotionModel
            ->select('studentpromotion.*, students_table.*')
            ->join('students_table', 'students_table.studentRefId = studentpromotion.studIdRefId')
            ->where('studentpromotion.promoStudClassId', $class_id)
            ->where('studentpromotion.studAcadmcYr', $academic_year_id)
            ->findAll();

        if (empty($data['promotion_list'])) {
            return redirect()->back()->with('error', 'There is no promotion statement for any student in this class for the academic year chosen');
        }

        return view('public/class_promotion_statement', $data);
    }
}