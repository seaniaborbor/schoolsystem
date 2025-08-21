<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\StaffModel;
use App\Models\PaymentModel;
use App\Models\StudentModel;
use App\Models\AdminStudNoteModel;
use App\Models\CoursesModel;
use App\Models\ClassesModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;
use App\Models\SchoolSetting;

class CoursesController extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function index()
    {
        $data = [];
        $data['passLink'] = 'courses';
        $data['userData'] = session()->get('userData');

        $coursesModel = new CoursesModel();

        
       $data['aall_courses'] = $coursesModel
                            ->select('COUNT(students_table.studentId) as total_students, coursestable.*')
                            ->join('students_table', 'students_table.studActivityChoice = coursestable.courseId', 'left')
                            ->groupBy('coursestable.courseId') // Add GROUP BY to handle the COUNT aggregate
                            ->findAll();

        $academicYearModel = new AcademicYearModel();
        $data['currentAcademicYear'] = $academicYearModel->findAll();

        $categoryModel = new CategoryModel();
        $data['all_categories'] = $categoryModel->findAll();

        $staffModel = new StaffModel();
        $data['all_staff'] = $staffModel->findAll();

       $rules = [
            'courseTitle' => [
                'rules' => 'required|min_length[6]|max_length[50]',
                'errors' => [
                    'required' => 'Course title is required.',
                    'min_length' => 'Course title must be at least 6 characters long.',
                    'max_length' => 'Course title cannot exceed 50 characters.'
                ]
            ],
            'aboutCourse' => [
                'rules' => 'required|min_length[200]|max_length[5000]',
                'errors' => [
                    'required' => 'Course description is required.',
                    'min_length' => 'Course description must be at least 200 characters long.',
                    'max_length' => 'Course description cannot exceed 5000 characters.'
                ]
            ],
            'courseCategory' => [
                'rules' => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required' => 'Course category is required.',
                    'min_length' => 'Category name must be at least 3 characters long.',
                    'max_length' => 'Category name cannot exceed 50 characters.'
                ]
            ],
            'courseImage' => [
                'rules' => 'uploaded[courseImage]|max_size[courseImage,6024]|is_image[courseImage]|mime_in[courseImage,image/jpeg,image/png,image/jpg]',
                'errors' => [
                    'uploaded' => 'Please upload a course image.',
                    'max_size' => 'Image size must not exceed 6MB.',
                    'is_image' => 'Uploaded file must be a valid image.',
                    'mime_in' => 'Only JPG, JPEG and PNG image formats are allowed.'
                ]
            ]
        ];

        if ($this->request->getMethod() === 'post') {
            if ($this->validate($rules)) {
                $courseImage = $this->request->getFile('courseImage');
                $courseImageName = $courseImage->getRandomName();

                if (!$courseImage->move('public_assets/img/cource/', $courseImageName)) {
                    return redirect()->to('/dashboard/courses')->with('error', 'Failed to upload image.');
                }

                $userData = session()->get('userData');

                $formData = [
                    'courseTitle'     => $this->request->getPost('courseTitle'),
                    'courseImage'     => $courseImageName,
                    'aboutCourse'     => $this->request->getPost('aboutCourse'),
                    'courseCategory'  => $this->request->getPost('courseCategory'),
                    'courseCreatedBy' => $userData['email'],
                    'courseUpdatedBy' => $userData['email'],
                    'courseLastUpdatedAt' => date('Y,m,d'),
                ];

                $coursesModel->save($formData);
                return redirect()->to('/dashboard/courses')->with('success', 'Course posted successfully.');
            }

            $data['validation'] = $this->validator;
        }

        return view('dashboard/courses', $data);
    }

    public function edit($id = null)
    {
        if (empty($id) || !is_numeric($id)) {
            return redirect()->to('/dashboard/courses')->with('error', 'Invalid course ID.');
        }

        $coursesModel = new CoursesModel();
        $course = $coursesModel->find($id);

        if (!$course) {
            return redirect()->to('/dashboard/courses')->with('error', 'Course not found.');
        }

        $data = [
            'passLink' => 'courses',
            'userData' => session()->get('userData'),
            'courses_data' => $course,
            'all_categories' => (new CategoryModel())->findAll(),
        ];

        $rules = [
            'courseTitle'     => 'required|min_length[6]|max_length[50]',
            'aboutCourse'     => 'required|min_length[200]|max_length[5000]',
            'courseCategory'  => 'required|min_length[3]|max_length[50]',
        ];

        $updateImage = false;

        $imageFile = $this->request->getFile('courseImage');
        if ($imageFile && $imageFile->isValid()) {
            $rules['courseImage'] = 'uploaded[courseImage]|max_size[courseImage,6024]|is_image[courseImage]|mime_in[courseImage,image/jpeg,image/png,image/jpg]';
            $updateImage = true;
        }

        if ($this->request->getMethod() === 'post') {
            if ($this->validate($rules)) {
                $formData = [
                    'courseTitle'    => $this->request->getPost('courseTitle'),
                    'aboutCourse'    => $this->request->getPost('aboutCourse'),
                    'courseCategory' => $this->request->getPost('courseCategory'),
                ];

                if ($updateImage) {
                    $newName = $imageFile->getRandomName();
                    if (!$imageFile->move('public_assets/img/cource/', $newName)) {
                        return redirect()->to('/dashboard/courses')->with('error', 'Failed to upload image.');
                    }
                    $formData['courseImage'] = $newName;
                }

                $coursesModel->update($id, $formData);
                return redirect()->to('/dashboard/courses')->with('success', 'Course updated successfully.');
            }

            $data['validation'] = $this->validator;
        }

        return view('dashboard/edit_courses', $data);
    }

    public function delete($id = null)
    {
        if (empty($id) || !is_numeric($id)) {
            return redirect()->to('/dashboard/courses')->with('error', 'Invalid course ID.');
        }

        $coursesModel = new CoursesModel();
        $course = $coursesModel->find($id);

        if (!$course) {
            return redirect()->to('/dashboard/courses')->with('error', 'Course not found.');
        }

        $coursesModel->delete($id);
        return redirect()->to('/dashboard/courses')->with('success', 'Course deleted successfully.');
    }


    public function vocational_class_stud_list($academicYearId, $courseId)
    {
        if (empty($academicYearId) || empty($courseId) || !is_numeric($academicYearId) || !is_numeric($courseId)) {
            return redirect()->to('/dashboard/courses')->with('error', 'Invalid parameters.');
        }
        $coursesModel = new CoursesModel();
        $course = $coursesModel->find($courseId);
        $year = new AcademicYearModel();
        $currentAcademicYear = $year->find($academicYearId);
        if (empty($course) || empty($currentAcademicYear)) {
            return redirect()->to('/dashboard/courses')->with('error', 'Course not found.');
        }
        $studentModel = new StudentModel();

        $students = $studentModel
            ->select('students_table.*, coursestable.courseTitle, gradeclasses.*')
            ->join('coursestable', 'students_table.studActivityChoice = coursestable.courseId')
            ->join('gradeclasses', 'students_table.studClass = gradeclasses.classId')
            ->where('students_table.studAcademicYear', $academicYearId)
            ->where('students_table.studActivityChoice', $courseId)
            ->findAll();
        

        $data['courseDetails'] = $course;
        $data['students'] = $students;
        $data['academicYearId'] = $currentAcademicYear;
        $data['passLink'] = 'courses';
        $data['userData'] = session()->get('userData');

    //    print_r($data);
    //    exit();

        return view('dashboard/vocational_class_stud_list', $data);
    }
        
}
