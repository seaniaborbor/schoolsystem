<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\AdminStudNoteModel;
use App\Models\CoursesModel;
use App\Models\ClassesModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;
use App\Models\PaymentModel;
use App\Models\StudentFolderModel;

use CodeIgniter\Exceptions\PageNotFoundException;

class StudentController extends BaseController
{
    protected StudentModel $model;
    protected CoursesModel $courseModel;

    public function __construct()
    {
        $this->model = new StudentModel();
        $this->courseModel = new CoursesModel();
        $this->classesModel = new ClassesModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->requirementModel = new RequirementModel();
        $this->paymentModel = new PaymentModel();
        $this->studentFolderModel = new StudentFolderModel();

        $this->checkAccess();

    }

    public function index()
    {
        $data = [
            'title' => 'Student Management',
            'students' => $this->model->join('gradeclasses','gradeclasses.classId = students_table.studClass')->orderBy('students_table.studentId', 'DESC')->findAll(), // Get all students without pagination
            'pendingCount' => $this->model->where('studentEnrollentStatus', 'Pending')->countAllResults(),
            'approvedCount' => $this->model->where('studentEnrollentStatus', 'Approved')->countAllResults(),
            'rejectedCount' => $this->model->where('studentEnrollentStatus', 'Rejected')->countAllResults(),
            'activities_courses' => $this->courseModel->findAll(),
            'classes' => $this->classesModel->findAll(),
            'academicYear' => $this->academicYearModel->findAll(),
            'passLink' => 'students'
        ];


        return view('dashboard/students', $data);
    }

    public function store()
    {
        $validationRules = [
            'studentName' => 'required|max_length[255]',
            'studentGender' => 'required|in_list[Male,Female,Other]',
            'studentDob' => 'required|valid_date',
            'studNationality' => 'required|max_length[100]',
            'studCountyOfOrign' => 'required|max_length[100]',
            'studTribe' => 'required|max_length[100]',
            'studCurrentAddress' => 'required|max_length[255]',
            'studParentGuardName' => 'required|max_length[255]',
            'studParentGuardPhone' => 'required|max_length[20]',
            'studClass' => 'required|max_length[2]',
            'studAcademicYear' => 'required|max_length[2]',
            'studActivityChoice' => 'max_length[255]',
            'studEnrolCategory' => 'required|max_length[4]',
            'studentProfilePic' => 'permit_empty|uploaded[studentProfilePic]|mime_in[studentProfilePic,image/jpg,image/jpeg,image/png]|max_size[studentProfilePic,2048]',
            'studentApplicationFile' => 'permit_empty|uploaded[studentApplicationFile]|mime_in[studentApplicationFile,application/pdf]|max_size[studentApplicationFile,5120]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data_to_save = [
                'studentName' => $this->request->getPost('studentName'),
                'studentGender' => $this->request->getPost('studentGender'),
                'studentDob' => $this->request->getPost('studentDob'),
                'studNationality' => $this->request->getPost('studNationality'),
                'studCountyOfOrign' => $this->request->getPost('studCountyOfOrign'),
                'studTribe' => $this->request->getPost('studTribe'),
                'studCurrentAddress' => $this->request->getPost('studCurrentAddress'),
                'studParentGuardName' => $this->request->getPost('studParentGuardName'),
                'studParentGuardPhone' => $this->request->getPost('studParentGuardPhone'),
                'studParentGuardEmail' => $this->request->getPost('studParentGuardEmail'),
                'studClass' => $this->request->getPost('studClass'),
                'studAcademicYear' => $this->request->getPost('studAcademicYear'),                
                'studActivityChoice' => $this->request->getPost('studActivityChoice'),
                'studEnrolCategory' => $this->request->getPost('studEnrolCategory'),
                'studentEnrollentStatus' => 'approved',
                'studCreatedAt' => date('Y-m-d H:i:s'),
                'studCreatedBy' => session()->get('userData')['id'],

        ];

        $uploadPath = FCPATH.'public_assets/img/students/';
        $profileDir = $uploadPath . 'profiles/';
        $documentDir = $uploadPath . 'documents/';
        helper('filesystem');

        $profilePic = $this->request->getFile('studentProfilePic');
        $applicationFile = $this->request->getFile('studentApplicationFile');

          if(!empty($profilePic) && $profilePic->isValid()){
                $profilePicName = $profilePic->getRandomName();
                $profilePic->move($profileDir, $profilePicName);
                $data_to_save['studentProfilePic'] = $profilePicName;
            }

            if(!empty($applicationFile) && $applicationFile->isValid()){
                $applicationFileName = $applicationFile->getRandomName();
                $applicationFile->move($documentDir, $applicationFileName);
                $data_to_save['studentApplicationFile'] = $applicationFileName;
            }




        if($this->model->save($data_to_save)){
            return redirect()->to('/dashboard/students')->with('success', 'Student saved successfully');
        }else{
            return redirect()->to('/dashboard/students')->with('error', 'Failed to upload images');
        }
    }



     public function store_update($studId)
    {
        $data_to_update = $this->model->find($studId);

        if(!$data_to_update){
            return redirect()->back()->with('error', "The student was not found");
            exit();
        }

        $validationRules = [
            'studentName' => 'required|max_length[255]',
            'studentGender' => 'required|in_list[Male,Female,Other]',
            'studentDob' => 'required|valid_date',
            'studNationality' => 'required|max_length[100]',
            'studCountyOfOrign' => 'required|max_length[100]',
            'studTribe' => 'required|max_length[100]',
            'studCurrentAddress' => 'required|max_length[255]',
            'studParentGuardName' => 'required|max_length[255]',
            'studParentGuardPhone' => 'required|max_length[20]',
            'studActivityChoice' => 'max_length[255]',
            'studentProfilePic' => 'permit_empty|uploaded[studentProfilePic]|mime_in[studentProfilePic,image/jpg,image/jpeg,image/png]|max_size[studentProfilePic,2048]',
            'studentApplicationFile' => 'permit_empty|uploaded[studentApplicationFile]|mime_in[studentApplicationFile,application/pdf]|max_size[studentApplicationFile,5120]'
        ];

         // check if the student has made payment, if so few data about his profile cannot be updated
        $payment_data = $this->paymentModel->where('pmtStudId', $studId)->first();

        if(empty($payment_data)){
            $validationRules['studAcademicYear'] = 'required|max_length[2]';
            $validationRules['studEnrolCategory'] = 'required|max_length[5]';
            $validationRules['studClass'] = 'required|max_length[2]';
        }

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $uploadPath = FCPATH.'public_assets/img/students/';
        $profileDir = $uploadPath . 'profiles/';
        $documentDir = $uploadPath . 'documents/';
        helper('filesystem');

        $profilePic = $this->request->getFile('studentProfilePic');

        $applicationFile = $this->request->getFile('studentApplicationFile');

            $data_to_update = [
                'studentName' => $this->request->getPost('studentName'),
                'studentGender' => $this->request->getPost('studentGender'),
                'studentDob' => $this->request->getPost('studentDob'),
                'studNationality' => $this->request->getPost('studNationality'),
                'studCountyOfOrign' => $this->request->getPost('studCountyOfOrign'),
                'studTribe' => $this->request->getPost('studTribe'),
                'studCurrentAddress' => $this->request->getPost('studCurrentAddress'),
                'studParentGuardName' => $this->request->getPost('studParentGuardName'),
                'studParentGuardPhone' => $this->request->getPost('studParentGuardPhone'),
                'studParentGuardEmail' => $this->request->getPost('studParentGuardEmail'),
                'studActivityChoice' => $this->request->getPost('studActivityChoice'),
                'studentEnrollentStatus' => 'approved',
                'studCreatedAt' => date('Y-m-d H:i:s'),
                'studCreatedBy' => session()->get('userData')['id'],
            ];

         if(empty($payment_data)){

            $data_to_update['studAcademicYear'] = $this->request->getPost('studAcademicYear');
            $data_to_update['studEnrolCategory'] = $this->request->getPost('studEnrolCategory');
            $data_to_update['studClass'] = $this->request->getPost('studClass');

        }

            
            if(!empty($profilePic) && $profilePic->isValid()){
                $profilePicName = $profilePic->getRandomName();
                $profilePic->move($profileDir, $profilePicName);
                $data_to_update['studentProfilePic'] = $profilePicName;
            }

            if(!empty($applicationFile) && $applicationFile->isValid()){
                $applicationFileName = $applicationFile->getRandomName();
                $applicationFile->move($documentDir, $applicationFileName);
                $data_to_update['studentApplicationFile'] = $applicationFileName;
            }

            if($this->model->update($studId, $data_to_update)){
                return redirect()->back()->with('success', "You successfully updated the current student profile");
            }else{
                return redirect()->back()->with('error', "An error occured while update this student information");
            }
    }



    public function view($id = null)
    {
        $the_student = $this->model->find($id);

        if (!$id || !$the_student = $this->model->find($id)) {
            throw new PageNotFoundException('Student not found');
        }

        $student = $this->model->where('studentId', $id)
            ->join('team', 'team.id = students_table.studCreatedBy')
            ->join('gradeclasses', 'gradeclasses.classId = students_table.studClass')
            ->join('academicyeartable', 'academicyeartable.academicYearId = students_table.studAcademicYear')
            ->first();

         // total amount that the student have paid lrd
            $totalMtThatHaveBeenPaidLRD = $this->paymentModel
                                        ->where('pmtStudId', $id)
                                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                        ->where('requirementstable.reqCurrency', "LRD")
                                        ->findAll();
        
        // total amount that the student have paid usd
            $totalMtThatHaveBeenPaidUSD = $this->paymentModel
                                        ->where('pmtStudId', $id)
                                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                        ->where('requirementstable.reqCurrency', "USD")
                                        ->findAll();

         // total amount that the student should pay 
            $totalMtToPayLRD = $this->requirementModel
                            ->where('reqYear', $student['studAcademicYear'])
                            ->where('requirementType', $student['studEnrolCategory'])
                            ->where('reqClassId', $student['studClass'])
                            ->where('requirementstable.reqCurrency', 'LRD')
                            ->findAll();

        // total amount that the student should pay 
            $totalMtToPayUSD = $this->requirementModel
                            ->where('reqYear', $student['studAcademicYear'])
                            ->where('requirementType', $student['studEnrolCategory'])
                            ->where('requirementstable.reqCurrency', 'USD')
                            ->where('reqClassId', $student['studClass'])
                            ->findAll();

        $data = [
            'title' => "{$student['studentName']} - Application",
            'student' => $student,
            'profilePath' => $student['studentProfilePic']
                ? base_url("public_assets/img/students/profiles/{$student['studentProfilePic']}") : null,
            'docPath' => base_url("public_assets/img/students/documents/{$student['studentApplicationFile']}"),
            'notesOrFiles' =>  $this->studentFolderModel->where('fileStudId', $id)->join('team', 'team.id = studentfolder.fileContentCreatedBy')->findAll(),
            'classes' => $this->classesModel->findAll(),

            'academicYear' => $this->academicYearModel->findAll(),

            'activities_courses' => $this->courseModel->findAll(),

            'paymentLog' => $this->paymentModel->where('pmtStudId', $id)
                                ->join('team', 'team.id = payments.pmtRecBy')
                                ->join('requirementstable','requirementstable.reqId = payments.pmtReqId')
                                ->findAll(),

            'paymentSummary' => $this->paymentModel->select('payments.*, requirementstable.reqName, requirementstable.reqCost, requirementstable.reqCurrency, SUM(payments.pmtAmt) AS totalPaid')
                                ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                ->where('payments.pmtStudId', $id)
                                ->groupBy('payments.pmtReqId')
                                ->findAll(),
                                 // Group by requirement

            'requirements' => $this->requirementModel->where('reqYear', $student['studAcademicYear'])
            ->where('requirementType', $student['studEnrolCategory'])->where('reqClassId', $student['studClass'])->findAll(),
            

            'studentFiles' => $this->studentFolderModel->where('fileStudId', $id)->findAll(),

            //
            'totalAmountAlreadyPaidUSD' => array_sum(array_column($totalMtThatHaveBeenPaidUSD, 'reqCost')),
            'totalAmountAlreadyPaidLRD' => array_sum(array_column($totalMtThatHaveBeenPaidLRD, 'reqCost')),

            // total amount that the student is to pay
            'totalAmountToPayUSD' => array_sum(array_column($totalMtToPayUSD, 'reqCost')),
            'totalAmountToPayLRD' => array_sum(array_column($totalMtToPayLRD, 'reqCost')),


            'passLink' => 'students',

            'studentClassId' => $student['studClass'],
            'studentAcademicYearId' => $student['studAcademicYear'],
            'studentEnrolmentCategory' => $student['studEnrolCategory'],
            'studentId' => $id,
        ];


        // print_r($data['notesOrFiles']);
        // exit();

      



        return view('dashboard/edit_students', $data);
    }

    public function approve($id)
    {
        return $this->updateStatus($id, 'Approved', [
            'studUpdatedAt' => date('Y-m-d H:i:s'),
            'studUpdatedBy' => session()->get('user_id')
        ]);
    }

   public function reject($id)
{
    return $this->updateStatus($id, 'Rejected', [
        'studUpdatedAt' => date('Y-m-d H:i:s'),
        'studUpdatedBy' => session()->get('user_id')
    ]);
}

public function suspend($id)
{
    return $this->updateStatus($id, 'Suspended', [
        'studUpdatedAt' => date('Y-m-d H:i:s'),
        'studUpdatedBy' => session()->get('user_id')
    ]);
}


    protected function updateStatus($id, string $status, array $extraData = [])
    {
        try {
            $student = $this->model->find($id);
            if (!$student) throw new \Exception('Student not found');

            $data = array_merge(['studentEnrollentStatus' => $status], $extraData);

            $this->model->update($id, $data);

            return redirect()->back()->with('success', "Application #{$student['studentRefId']} {$status} successfully!");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', "Failed to {$status} application: " . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $student = $this->model->find($id);
            if (!$student) throw new \Exception('Student not found');

            $profilePath = WRITEPATH . "../public_assets/img/students/profiles/{$student['studentProfilePic']}";
            $docPath = WRITEPATH . "../public_assets/img/students/documents/{$student['studentApplicationFile']}";

            if (file_exists($profilePath)) @unlink($profilePath);
            if (file_exists($docPath)) @unlink($docPath);

            $this->model->delete($id);

            return redirect()->to('/dashboard/students')->with('success', 'Student deleted successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete student: ' . $e->getMessage());
        }
    }

    public function ntr($id)
    {
        
        return $this->updateStatus($id, 'NTR', [
            'studUpdatedAt' => date('Y-m-d H:i:s'),
            'studUpdatedBy' => session()->get('userData')['id']
        ]);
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
