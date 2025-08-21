<?php namespace App\Controllers;

use App\Models\ClassesModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;
use App\Models\StudentModel;
use App\Models\PaymentModel;



class ClassesController extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new ClassesModel();
        $this->academicYear = new AcademicYearModel();
        $this->requirementModel = new RequirementModel();
        $this->studentModel = new StudentModel();
        $this->paymentModel = new PaymentModel();
        $this->checkAccess();

    }
    
    public function index()
        {
            // Load pagination library
            $data = [];

            $data['passLink'] = 'classes';

            $data['classes'] = $this->model->findAll();
            $data['academicYear'] = $this->academicYear->findAll();
            $data['total_students'] = $this->studentModel->countAll();

            // print_r($data['academicYear']);
            // exit();

            $validationRules = [
                'className' => [
                    'label' => 'Class Name',
                    'rules' => 'required|min_length[2]|max_length[100]|is_unique[gradeclasses.className]',
                    'errors' => [
                        'required'   => 'The {field} field is required.',
                        'min_length' => 'The {field} must be at least 2 characters long.',
                        'max_length' => 'The {field} must not exceed 100 characters.',
                        'max_length' => 'The {field} must not exceed 100 characters.'
                    ]
                ],
                'classDescription' => [
                    'label' => 'Class Description',
                    'rules' => 'required|min_length[5]|max_length[255]',
                    'errors' => [
                        'required'   => 'The {field} field is required.',
                        'min_length' => 'The {field} must be at least 5 characters long.',
                        'is_unique' => 'The {field} is already used'
                    ]
                ]
            ];

            
            if($this->request->getMethod() == "post"){

                if(!$this->validate($validationRules)){
                    $data['validationErrors'] = $this->validator;
                }else{
                    $classInfo['className'] = $this->request->getPost('className');
                    $classInfo['classDescription'] = $this->request->getPost('classDescription');

                    if($this->model->save($classInfo)){
                        return redirect()->back()->with('success', "A class was added successfully to your school");
                    }else{
                        return redirect()->back()->with("error", "An error occured while adding a class");
                    }
                }
            }

            return view('dashboard/classes', $data);
    }


public function view_a_class($classId, $academicYear)
{
    $data = [];

    $data['passLink'] = 'classes';
    $data['class'] = $this->model->find($classId);
    $data['academicYear'] = $this->academicYear->find($academicYear);
    $data['academicYearId'] = $academicYear;

    // New student requirements
    $data['new_student_requirements'] = $this->requirementModel
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'new')
        ->findAll();

    // Old student requirements
    $data['old_student_requirements'] = $this->requirementModel
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'old')
        ->findAll();

    // Sum for new student requirements in LRD
    $newSumLRD = $this->requirementModel
        ->selectSum('reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'new')
        ->where('reqCurrency', 'LRD')
        ->first();
    $data['new_total_lrd'] = $newSumLRD['reqCost'] ?? 0;

    // Sum for new student requirements in USD
    $newSumUSD = $this->requirementModel
        ->selectSum('reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'new')
        ->where('reqCurrency', 'USD')
        ->first();
    $data['new_total_usd'] = $newSumUSD['reqCost'] ?? 0;

    // Sum for old student requirements
    $oldSumLRD = $this->requirementModel
        ->selectSum('reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'old')
        ->where('reqCurrency', 'LRD')
        ->first();
    $data['old_total_lrd'] = $oldSumLRD['reqCost'] ?? 0;

    // Sum for old student requirements
    $oldSumUSD = $this->requirementModel
        ->selectSum('reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYear)
        ->where('requirementType', 'old')
        ->where('reqCurrency', 'USD')
        ->first();
    $data['old_total_usd'] = $oldSumUSD['reqCost'] ?? 0;


    // Count grouped students by gender + enrolment
    $builder = $this->studentModel->builder();
    $builder->select('studentGender, studEnrolCategory, COUNT(*) as total')
        ->where('studClass', $classId)
        ->where('studAcademicYear', $academicYear)
        ->groupBy(['studentGender', 'studEnrolCategory']);
    $query = $builder->get()->getResult();

    // Initialize counters
    $totals = [
        'total_female_old_students' => 0,
        'total_male_old_students'   => 0,
        'total_male_new_students'   => 0,
        'total_female_students'     => 0,
    ];

    foreach ($query as $row) {
        $gender = strtolower($row->studentGender);
        $category = strtolower($row->studEnrolCategory);
        $count = $row->total;

        if ($gender === 'female' && $category === 'old') {
            $totals['total_female_old_students'] = $count;
        }

        if ($gender === 'male' && $category === 'old') {
            $totals['total_male_old_students'] = $count;
        }

        if ($gender === 'male' && $category === 'new') {
            $totals['total_male_new_students'] = $count;
        }

        if ($gender === 'female') {
            $totals['total_female_students'] += $count;
        }
    }

    $data = array_merge($data, $totals);

    // Get all students (optional for display)
    $data['class_students'] = $this->studentModel
        ->where('studClass', $classId)
        ->where('studAcademicYear', $academicYear)
        ->findAll();

    return view('dashboard/a_class.php', $data);
}



public function get_balance_list($classId, $academicYearId)
{
    $data = [];
    $data['passLink'] = 'classes';

    // Validate class ID
    if (!$this->model->find($classId)) {
        return redirect()->back()->with('error', 'Invalid class ID.');
    }

    // Validate academic year ID
    if (!$this->academicYear->find($academicYearId)) {
        return redirect()->back()->with('error', 'Invalid academic year ID.');
    }

    // Get student category from POST request
    $studentCategory = $this->request->getPost('studentCategory'); 
    if (empty($studentCategory)) {
        return redirect()->back()->with('error', 'Please select a student type.');
    }

    // Get total students in the class for the academic year and category
    $data['total_students_in_class'] = $this->studentModel
        ->where('studClass', $classId)
        ->where('studAcademicYear', $academicYearId)
        ->where('studEnrolCategory', $studentCategory)
        ->countAllResults();

    // Get total requirement cost in LRD for this class/year
    $data['total_lrd'] = $this->requirementModel
        ->selectSum('reqCost', 'reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYearId)
        ->where('reqCurrency', 'LRD')
        ->where('requirementType', $studentCategory)
        ->first()['reqCost'] ?? 0;

    // Get total requirement cost in USD
    $data['total_usd'] = $this->requirementModel
        ->selectSum('reqCost', 'reqCost')
        ->where('reqClassId', $classId)
        ->where('reqYear', $academicYearId)
        ->where('reqCurrency', 'USD')
        ->where('requirementType', $studentCategory)
        ->first()['reqCost'] ?? 0;

    // Calculate expected payments
    $data['expected_payment_lrd'] = $data['total_lrd'] * $data['total_students_in_class'];
    $data['expected_payment_usd'] = $data['total_usd'] * $data['total_students_in_class'];

    // Get total collected in LRD
    $data['total_collected_lrd'] = $this->paymentModel
        ->selectSum('pmtAmt', 'pmtAmt')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->join('students_table', 'students_table.studentId = payments.pmtStudId')
        ->where('requirementstable.reqClassId', $classId)
        ->where('requirementstable.reqYear', $academicYearId)
        ->where('requirementstable.reqCurrency', 'LRD')
        ->where('students_table.studEnrolCategory', $studentCategory)
        ->first()['pmtAmt'] ?? 0;

    // Get total collected in USD
    $data['total_collected_usd'] = $this->paymentModel
        ->selectSum('pmtAmt', 'pmtAmt')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->join('students_table', 'students_table.studentId = payments.pmtStudId')
        ->where('requirementstable.reqClassId', $classId)
        ->where('requirementstable.reqYear', $academicYearId)
        ->where('requirementstable.reqCurrency', 'USD')
        ->where('students_table.studEnrolCategory', $studentCategory)
        ->first()['pmtAmt'] ?? 0;

    // Calculate total balance
    $data['balance_lrd'] = $data['expected_payment_lrd'] - $data['total_collected_lrd'];
    $data['balance_usd'] = $data['expected_payment_usd'] - $data['total_collected_usd'];

    // Get class and academic year names
    $data['class'] = $this->model->find($classId)['className'] ?? 'Unknown Class';
    $data['academicYear'] = $this->academicYear->find($academicYearId)['academicYear'] ?? 'Unknown Academic Year';

    // Get total payment by each student in LRD
    $data['ld_payment_list'] = $this->paymentModel
        ->select('students_table.*, payments.pmtStudId, SUM(payments.pmtAmt) as total_paid')
        ->join('students_table', 'students_table.studentId = payments.pmtStudId')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->where('requirementstable.reqClassId', $classId)
        ->where('requirementstable.reqYear', $academicYearId)
        ->where('requirementstable.reqCurrency', 'LRD')
        ->where('students_table.studEnrolCategory', $studentCategory)
        ->groupBy('payments.pmtStudId')
        ->orderBy('students_table.studentName', 'ASC')
        ->findAll();

    // Get total payment by each student in USD
    $data['usd_payment_list'] = $this->paymentModel
        ->select('students_table.*, payments.pmtStudId, SUM(payments.pmtAmt) as total_paid')
        ->join('students_table', 'students_table.studentId = payments.pmtStudId')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->where('requirementstable.reqClassId', $classId)
        ->where('requirementstable.reqYear', $academicYearId)
        ->where('requirementstable.reqCurrency', 'USD')
        ->where('students_table.studEnrolCategory', $studentCategory)
        ->groupBy('payments.pmtStudId')
        ->orderBy('students_table.studentName', 'ASC')
        ->findAll();
    
    // student category
    $data['studentCategory'] = $studentCategory;
    $data['classId'] = $classId;
    $data['academicYearId'] = $academicYearId;

    return view('dashboard/a_class_payment_list', $data);
}



public function generate_report()
{
    $data = [];
    $data['passLink'] = 'classes';

    // Get all classes and academic years for the form dropdowns
    $data['classes'] = $this->model->findAll();
    $data['academicYear'] = $this->academicYear->findAll();

    if ($this->request->getMethod() === 'post') {
        // Get the class ID from the POST request
        $classId = $this->request->getPost('reportClass');
        // Get the academic year from the POST request
        $academicYear = $this->request->getPost('reportYear');
        
        // Validate the class ID
        if (!$classId || !$this->model->find($classId)) {
            return redirect()->back()->with('error', 'Invalid class selected.');
        }
        
        // Validate the academic year
        if (!$academicYear || !$this->academicYear->find($academicYear)) {
            return redirect()->back()->with('error', 'Invalid academic year selected.');
        }

        // Get the enrollment based on the class and academic year
        $data['students'] = $this->studentModel
            ->select('students_table.*, academicyeartable.academicYear')
            ->join('academicyeartable', 'academicyeartable.academicYearId = students_table.studAcademicYear')
            ->where('studClass', $classId)
            ->where('studAcademicYear', $academicYear)
            ->findAll();

        // Pass the filter parameters back to view
        $data['classId'] = $classId;
        $data['academicYear'] = $this->academicYear->findAll();
    }

    return view('dashboard/generate_class_enroll_report', $data);
}



private function checkAccess()
    {
        $session = session();
        $user = $session->get('userData');

        // Redirect if user role is not MED
        if (!$user || ($user['userRole'] !== "REG" && $user['userRole'] !== "SUDO")) {
            header('Location: ' . base_url('/dashboard'));
            session()->setFlashdata('error', 'You are not allowed to access this route');
            exit();
        }
    }






}