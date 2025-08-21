<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentPromotionModel;
use App\Models\AcademicYearModel;
use App\Models\ClassesModel;


class StudentPromotionController extends BaseController
{
    protected $promotionModel;

    public function __construct()
    {
        $this->promotionModel = new StudentPromotionModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->classesModel = new ClassesModel();
        $this->checkAccess();

    }

    // Show all promotions
    public function index($class_id, $academic_year_id)
    {
        $data['passLink'] = 'promotion';
        
        $data['academic_year'] = $this->academicYearModel->find($academic_year_id);
        $data['classes_detail'] = $this->classesModel->find($class_id);

        // check that the class and academic year exist before proceding 
         if(empty($data['academic_year']) || empty($data['classes_detail'])){
            return redirect()->back()->with('error','There was an unknown error. Try again');
            exit();
        }

        // query the promotion list
        $data['promotion_list'] = $this->promotionModel
                                ->select('studentpromotion.*, students_table.*') // select needed columns
                                ->join('students_table', 'students_table.studentRefId = studentpromotion.studIdRefId')
                                ->where('studentpromotion.promoStudClassId', $class_id)
                                ->where('studentpromotion.studAcadmcYr', $academic_year_id)
                                ->findAll();
        
        // check that the class and academic year exist before proceding 
         if(empty($data['promotion_list'])){
            return redirect()->back()->with('error','There is no promotion statement for any student in this class for the academic year choosen');
            exit();
        }

       return view("dashboard/class_promotion_statement", $data);
    }

    // Show form for creating new promotion
    public function create()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'studIdRefId'   => 'required|min_length[9]',
            'studPromoStmt' => 'required|string|max_length[255]',
            'studAcadmcYr'  => 'required|string|max_length[50]',
            'promoStudClassId' => 'required',
            'studConduct'   => 'required|string|max_length[255]',
            'studAvrge'     => 'required|decimal',
        ]);

        if($this->promotionModel->where('studIdRefId', $this->request->getPost('studIdRefId'))->first()){
            return redirect()->back()->with('error', 'This student promotion statement is already set and cannot be changed');
            exit();
        }

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with("error", "There was a validation error");
        }
        
        if($this->promotionModel->save([
            'studIdRefId'   => $this->request->getPost('studIdRefId'),
            'studPromoStmt' => $this->request->getPost('studPromoStmt'),
            'studAcadmcYr'  => $this->request->getPost('studAcadmcYr'),
            'promoStudClassId'  => $this->request->getPost('promoStudClassId'),
            'studConduct'   => $this->request->getPost('studConduct'),
            'studPromotedBy' => session()->get('userData')['id'],
            'studAvrge'     => $this->request->getPost('studAvrge'),
        ])){
            return redirect()->back()->with('success', 'Promotion added successfully.');
        }else{
            return redirect()->back()->with('error', 'There was an error');
        };

    }

   
  
    // Delete promotion
    public function delete($id)
    {
        $this->promotionModel->delete($id);
        return redirect()->to('/dashboard/classes')->with('success', 'Promotion deleted successfully.');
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
