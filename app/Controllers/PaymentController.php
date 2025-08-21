<?php namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\StudentModel;
use App\Models\AdminStudNoteModel;
use App\Models\CoursesModel;
use App\Models\ClassesModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;
use App\Models\PinModel;

class PaymentController extends BaseController
{

    protected $paymentModel;


    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->studentModel = new StudentModel();
        $this->requirementModel = new RequirementModel();
        $this->siteSetting = new PinModel();
        $this->adminStudNoteModel = new AdminStudNoteModel();
        $this->coursesModel = new CoursesModel();
        $this->classesModel = new ClassesModel();
        $this->academicYearModel = new AcademicYearModel();

        $this->checkAccess();
        
    }

    // Save a new payment
   public function store()
        {
            $rules = [
                'pmtAmt' => [
                    'label' => 'Payment Amount',
                    'rules' => 'required|numeric',
                    'errors' => [
                        'required' => '{field} is required.',
                        'numeric'  => '{field} must be a number.'
                    ]
                ],
                'pmtStudId' => [
                    'label' => 'Student ID',
                    'rules' => 'required|integer',
                    'errors' => [
                        'required' => '{field} is required.',
                        'integer'  => '{field} must be a valid ID.'
                    ]
                ],

                'pmtReqId' => [
                    'label' => 'Requirement ID',
                    'rules' => 'required|integer',
                    'errors' => [
                        'required' => '{field} is required.',
                        'integer'  => '{field} must be a valid ID.'
                    ]
                ],
                'pmtRecBy' => [
                    'label' => 'Received By',
                    'rules' => 'required|string',
                    'errors' => [
                        'required' => '{field} is required.',
                        'string'   => '{field} must be valid text.'
                    ]
                ]
            ];

            if (!$this->validate($rules)) {
                echo json_encode($this->validator->getErrors());
                exit();
                return redirect()->back()->withInput()->with('error', 'There was a validation error');
            }

            // check if payment is neccessary to be made 

            $payment_to_be_made = $this->request->getPost('pmtAmt');
            $payment_req_ment  = $this->request->getPost('pmtReqId');
            $payment_stud   = $this->request->getPost('pmtStudId');

            // check if this requiremen exists
            $requirement = $this->requirementModel->find($payment_req_ment);
            // print_r($requirement);
            // exit();
            if(empty($requirement)){
               
                return redirect->back()->with("error", "The requirement doesn't even exist");
            }

            // validate that the student is to pay this requirement 

            $student = $this->studentModel->find($payment_stud);
                if (!$student) {
                    return redirect()->back()->with('error', 'Student does not exist');
                    exit();
                }

                // print_r($student);
                // exit();  
            
            // ensure that the student is not panding, nor has NTR in student table
            if($student['studentEnrollentStatus'] == 'Pending' || $student['studentEnrollentStatus'] == 'NTR'){
                return redirect()->back()->with('error', 'The student is not eligible for payment base on their enrollment status');
                exit();
            }

            

            if($student['studAcademicYear'] != $requirement['reqYear'] || $student['studClass'] != $requirement['reqClassId']){
                return redirect()->back()->with('error', 'The requirement does not apply to this student');
                exit(); 
            }

            

            // check if the student is paying more than what is to be paid for a requirement 
           $result = $this->paymentModel
                    ->select('SUM(pmtAmt) as total_paid')
                    ->where('pmtStudId', $payment_stud)
                    ->where('pmtReqId', $payment_req_ment)
                    ->first(); // Use first() to get a single row

            $total_paid_for_this_requirement = $result['total_paid'] ?? 0;
            $total_to_pay_for_this_requirement = $requirement['reqCost'];
            
            if($payment_to_be_made+$total_paid_for_this_requirement > $total_to_pay_for_this_requirement){
                return redirect()->back()->with('error', 'The amount entered is an overcharged for the student. Reduce the amount and try again');
                exit();
            }

            $this->paymentModel->save([
                'pmtAmt'       => $this->request->getPost('pmtAmt'),
                'pmtStudId'    => $this->request->getPost('pmtStudId'),
                'pmtReqId'     => $this->request->getPost('pmtReqId'),
                'pmtRecBy'     => $this->request->getPost('pmtRecBy'),
                'pmtEditedBy'  => $this->request->getPost('pmtRecBy'),
                'pmtRecDate'   => date('Y-m-d'),
                'pmtEditedAt'  => date('Y-m-d'),
            ]);

            return redirect()->back()->with('success', 'Payment recorded successfully.');
        }


    public function receipt($id){

        $data['passLink'] = 'payment';

        $stud_receipt = $this->paymentModel->join('students_table',  'payments.pmtStudId = students_table.studentId')
                                            ->join('team', 'team.id = payments.pmtRecBy')
                                            ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                            ->where('payments.pmtId', $id)->first();
        
        // print_r($stud_receipt);
        // exit();
        
         // total amount that the student should pay 
        $data['totalMtToPay'] = $this->requirementModel->find($stud_receipt['reqId'])['reqCost'];
        // find the sum of all the payment made by the student for this requirement 
        $totalPaidRow = $this->paymentModel
            ->select('SUM(pmtAmt) as total_paid')
            ->where('pmtStudId', $stud_receipt['pmtStudId'])
            ->where('pmtReqId', $stud_receipt['pmtReqId'])
            ->first();

        $data['totalPaid'] = $totalPaidRow['total_paid'] ?? 0;
        
        if(empty($stud_receipt)){
            return redirect()->back()->with('error', 'receipt not found or may have been deleted');
        }

        // get all the requirements base on the receipt above for the student class & academic year
        $data['requirements'] = $this->requirementModel->where('reqYear', $stud_receipt['studAcademicYear'])
            ->where('requirementType', $stud_receipt['studEnrolCategory'])->where('reqClassId', $stud_receipt['studClass'])->findAll();
      

        $data['receipt'] = $stud_receipt;
        // print_r($data['receipt']);
        // exit();
        $data['passLink'] = 'students';

    
        return view("dashboard/stud_receipt", $data);             

    }

    // store_update 

      // Save a new payment
public function store_update($receipt_id)
{
    // Validation rules
    $rules = [
        'pmtAmt' => [
            'label' => 'Payment Amount',
            'rules' => 'required|numeric',
            'errors' => [
                'required' => '{field} is required.',
                'numeric'  => '{field} must be a number.'
            ]
        ],
        'pmtStudId' => [
            'label' => 'Student ID',
            'rules' => 'required|integer',
            'errors' => [
                'required' => '{field} is required.',
                'integer'  => '{field} must be a valid ID.'
            ]
        ],
        'pmtReqId' => [
            'label' => 'Requirement ID',
            'rules' => 'required|integer',
            'errors' => [
                'required' => '{field} is required.',
                'integer'  => '{field} must be a valid ID.'
            ]
        ],
        'pmtRecBy' => [
            'label' => 'Received By',
            'rules' => 'required|string',
            'errors' => [
                'required' => '{field} is required.',
                'string'   => '{field} must be valid text.'
            ]
        ]
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'There was a validation error');
    }

    // Get form inputs
    $payment_to_be_made = (float) $this->request->getPost('pmtAmt');
    $payment_req_ment   = (int) $this->request->getPost('pmtReqId');
    $payment_stud       = (int) $this->request->getPost('pmtStudId');

    // Check if requirement exists
    $requirement = $this->requirementModel->find($payment_req_ment);
    if (empty($requirement)) {
        return redirect()->back()->with('error', "The requirement doesn't exist");
    }

    // Validate that student exists
    $student = $this->studentModel->find($payment_stud);
    if (!$student) {
        return redirect()->back()->with('error', 'Student does not exist');
    }

    // Ensure student is eligible for payment
    if ($student['studentEnrollentStatus'] != 'Approved') {
        return redirect()->back()->with('error', 'The student is not eligible for payment based on their enrollment status');
    }

    // Ensure requirement matches student academic year and class
    if ($student['studAcademicYear'] != $requirement['reqYear'] || $student['studClass'] != $requirement['reqClassId']) {
        return redirect()->back()->with('error', 'The requirement does not apply to this student');
    }

    // Get total already paid for this requirement by this student, excluding the current payment
    $total_paid_row = $this->paymentModel
        ->select('SUM(pmtAmt) as total_paid')
        ->where('pmtStudId', $payment_stud)
        ->where('pmtReqId', $payment_req_ment)
        ->where('pmtId !=', $receipt_id) // exclude current record
        ->get()
        ->getRow();

    $total_paid_so_far = $total_paid_row->total_paid ?? 0;
    $total_to_pay_for_this_requirement = $requirement['reqCost'];

    // Check for overpayment
    if (($total_paid_so_far + $payment_to_be_made) > $total_to_pay_for_this_requirement) {
        return redirect()->back()->with('error', 'The amount entered will cause overpayment. Reduce the amount and try again');
    }

    // Update payment record
    $this->paymentModel->update($receipt_id, [
        'pmtAmt'      => $payment_to_be_made,
        'pmtStudId'   => $payment_stud,
        'pmtReqId'    => $payment_req_ment,
        'pmtEditedBy' => session()->get('userData')['id'],
        'pmtEditedAt' => date('Y-m-d'),
    ]);

    return redirect()->back()->with('success', 'Receipt updated successfully.');
}



    // financial report 
  public function financial_report()
{
    $validationRules = [
        'startDate' => [
            'label' => 'Start Date',
            'rules' => 'required|valid_date[Y-m-d]',
            'errors' => [
                'required' => '{field} is required.',
                'valid_date' => '{field} must be a valid date in Y-m-d format.'
            ]
        ],
        'endDate' => [
            'label' => 'End Date',
            'rules' => 'required|valid_date[Y-m-d]',
            'errors' => [
                'required' => '{field} is required.',
                'valid_date' => '{field} must be a valid date in Y-m-d format.'
            ]
        ]
    ];

    if ($this->request->getMethod() === 'post') {
        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('error', 'There was a validation error');
        }

        $startDate = $this->request->getPost('startDate');
        $endDate = $this->request->getPost('endDate');

        // Fetch payments within the date range
        $payments = $this->paymentModel
            ->select('payments.*, students_table.*, 
                     team.fullName, team.position, requirementstable.*')
                    ->join('students_table', 'payments.pmtStudId = students_table.studentId')
                    ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                    ->join('team', 'team.id = payments.pmtRecBy')
                    ->where('pmtRecDate >=', $startDate)
                    ->where('pmtRecDate <=', $endDate)
                    ->orderBy('pmtRecDate', 'DESC')
                    ->findAll();
        
    // Get total paid in LRD
    $total_lrd  = $this->paymentModel
        ->select('SUM(pmtAmt) as total_paid, requirementstable.reqCurrency,  requirementstable.*')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->where('pmtRecDate >=', $startDate)
        ->where('pmtRecDate <=', $endDate)
        ->where('reqCurrency', "LRD")
        ->get()
        ->getRow();
    
    // get total paid in USD
     $total_usd  = $this->paymentModel
        ->select('SUM(pmtAmt) as total_paid, requirementstable.reqCurrency')
        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
        ->where('pmtRecDate >=', $startDate)
        ->where('pmtRecDate <=', $endDate)
        ->where('reqCurrency', "USD")
        ->get()
        ->getRow();


        return view('dashboard/financial_report', [
            'payments' => $payments,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'total_lrd' => $total_lrd,
            'total_usd' => $total_lrd,
            'total_lrd' => $total_usd,
            'passLink' => 'dashboard',
        ]);
    }

    // Initial load - show empty form
    return view('dashboard/financial_report');
}


// route to email receipt 

public function mail_receipt(){

        // validation rules
        $validationRules = [
            'pmtId' => [
                'label' => 'Receipt ID',
                'rules' => 'required|integer'
            ],
            'recipientEmail' => [
                'label' => 'Recipient Email',
                'rules' => 'required|valid_email'
            ],
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->with('error', 'There was a validation error');
        }

        $receipt_id = $this->request->getPost('pmtId');
        $reciepientEmail = $this->request->getPost('recipientEmail');

        // verify that the payment id exists
        $receipt = $this->paymentModel->join('students_table', 'payments.pmtStudId = students_table.studentId')
                                        ->join('team', 'team.id = payments.pmtRecBy')
                                        ->join('gradeclasses', 'gradeclasses.classId = students_table.studClass')
                                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                        ->where('payments.pmtId', $receipt_id)->first();
        if(empty($receipt)){
            return redirect()->back()->with('error', 'Receipt not found or may have been deleted');
        }
       

         $verificationLink = base_url('verify_receipt/' . $receipt_id);
            
            
           // write the message containg the transaction details
            $message = "<h2>Payment Receipt</h2>";
            $message .= "<p>Dear " . esc($receipt['studentName']) . ",</p>";
            $message .= "<p>Thank you for your payment. Here are the details of your transaction:</p>";
            $message .= "<table style='width: 100%; border-collapse: collapse;'>";
            $message .= "<tr><th style='text-align: left;'>Receipt No:</th><td>" . str_pad($receipt['pmtId'], 5, '0', STR_PAD_LEFT) . "</td></tr>";
            $message .= "<tr><th style='text-align: left;'>Item Paid For:</th><td>" . esc($receipt['reqName']) . " (" . ucfirst($receipt['requirementType']) . ")</td></tr>";
            $message .= "<tr><th style='text-align: left;'>Amount Paid:</th><td><strong class='text-success'>USD $" . esc($receipt['pmtAmt']) . "</strong></td></tr>";
            $message .= "<tr><th style='text-align: left;'>Payment Date:</th><td>" . date('F d, Y', strtotime($receipt['pmtRecDate'])) . "</td></tr>";
            $message .= "<tr><th style='text-align: left;'>Received By:</th><td>" . esc($receipt['fullName']) . " (" . esc($receipt['position']) . ")</td></tr>";
            $message .= "</table>";
            $message .= "<h3>Student Information</h3>";
            $message .= "<table style='width: 100%; border-collapse: collapse;'>";
            $message .= "<tr><td><strong>Name:</strong> " . esc($receipt['studentName']) . "</td>";
            $message .= "<td><strong>Class:</strong> " . esc($receipt['className']) . "</td></tr>";
            $message .= "<tr><td><strong>Ref ID:</strong> " . esc($receipt['studentRefId']) . "</td>";
            $message .= "<td><img src='" . base_url('public_assets/img/students/profiles/' . $receipt['studentProfilePic']) . "' alt='Student Photo' style='height: 80px;' class='rounded border'></td></tr>";
            $message .= "</table>";
            // Add verification link
            $message .= "<p>To verify this receipt, please click the link below:</p>";
            $message .= "<p><a href='" . esc($verificationLink) . "'>Verify Receipt</a></p>";
            // add qr code to the message
            $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?data=" . urlencode($verificationLink) . "&size=150x150";
            // add the QR code image to the message
            $message .= "<p><img src='" . esc($qrCodeUrl) . "' alt='QR Code' style='width: 100px;'></p>";

    
        
            $to =  $reciepientEmail; // recipient email address
            // subject of the email
            $subject = "Payment Receipt - " . esc($receipt['studentName']) . " (" . esc($receipt['studentRefId']) . ")";
            
            $email = \Config\Services::email();
            $email->setFrom("tarnuepb@gmail.com", 'St. Philip High School');
            $email->setTo($to);
            $email->setSubject($subject);
            $email->setMessage($message);

            if($email->send()){
                return redirect()->back()->with('success', 'Registration successful! Please login.');                
            }else{
              //  print_r($email->printDebugger(['headers']));
            
            return redirect()->back()->withInput()->with('error', 'Registration failed. Please try again.');
        }
}

public function delete_receipt()
{
    $receipt_id = $this->request->getPost('paymentId');
    // verify that the payment id exists
    $receipt = $this->paymentModel->find($receipt_id);
    if (empty($receipt)) {
        return redirect()->back()->with('error', 'Receipt not found or may have been deleted');
    }

    // validate the code to delete item from the system.
    $validationRules = [
        'schoolDeleteCode' => 'required|min_length[5]'
    ];

    if(!$this->validate($validationRules)){
        return redirect()->back()->with('error', 'There was a validation error. Make sure the delete is 5 above');
        exit();
    }

    // check if the the validation code is correct 
    $setting = $this->siteSetting->find(1);
    $deleteCode = $this->request->getPost('schoolDeleteCode');
   

    if(password_verify($deleteCode, $setting['pin'])){
        if($this->paymentModel->delete($receipt_id)){
            return redirect()->to('/dashboard/classes')->with('success', 'Receipt deleted successfully.');
        }
    }else{
        return redirect()->back()->with('error', 'You do not have permission to delete this receipt.');
    }

}


public function requirement_payment_list($requirement_id){

        $data['passLink'] = "classes";
        // check the requirement exists
        $requirement = $this->requirementModel->find($requirement_id);
        if(!$requirement_id){
            return redirect()->back()->with("error", "This requirement does't even exist. It may have been deleted");
        }

        // get the payment log of this payment 
        $payment_requirement_log = $this->paymentModel->select('requirementstable.*, payments.*, sum(payments.pmtAmt) as total_paid, students_table.*')
                                                ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                                ->join('students_table', 'students_table.studentId = payments.pmtStudId')
                                                ->groupBy('students_table.studentId', "DESC")
                                                ->where('requirementstable.reqId', $requirement_id)
                                                ->findAll();
        if(empty($payment_requirement_log)){
            return redirect()->back()->with("error", "Ops. There's no one in the class who has pay for this requirement.");
            exit();
        }
        $total_students_in_class = $this->studentModel->where('studClass', $requirement['reqClassId'])
                                                ->where('studAcademicYear', $requirement['reqYear'])
                                                ->where('studEnrolCategory', $requirement['requirementType'])
                                                ->where('studentEnrollentStatus !=', 'NTR')
                                                ->where('studentEnrollentStatus !=', 'Pending')
                                                ->countAllResults();

        $data['requirement_payment_log'] = $payment_requirement_log;
        $data['requirement_cost'] = $requirement['reqCost'];
        $data['total_students_in_class'] = $total_students_in_class;
        $data['expected_payment'] = $total_students_in_class * $requirement['reqCost'];
        $data['total_collected'] = array_sum(array_column($payment_requirement_log, 'total_paid')) ?? 0;
        $data['balance'] = $data['expected_payment'] - $data['total_collected'];

        $data['requirementName'] = $requirement['reqName'];
        $data['academicYear'] = $this->academicYearModel->find($requirement['reqYear'])['academicYear'];
        $data['requirementClass'] = $this->classesModel->find($requirement['reqClassId'])['className'];
        $data['requirementType'] = $requirement['requirementType'];

        // print_r($data);
        // exit();

       

        return view('dashboard/requirement_payment_log', $data);
    }


    public function payment_log(){

        $data['passLink'] = "classes";

        $data['recentStudents'] =  $this->paymentModel->join('students_table', 'students_table.studentId = payments.pmtStudId')
                                            ->join('team', 'team.id = payments.pmtRecBy')
                                            ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                            ->select('payments.*, students_table.*, requirementstable.reqName, requirementstable.reqCurrency, team.fullName')
                                            ->orderBy('pmtRecDate', 'DESC')->findAll();

        // print_r($data['recentStudents']);
        // exit();

        return view('dashboard/payment_log', $data);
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
