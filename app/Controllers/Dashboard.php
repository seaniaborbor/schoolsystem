<?php namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\StaffModel;
use App\Models\CoursesModel;
use App\Models\EventModel;
use App\Models\PaymentModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;
use App\Models\BlogModel;
use App\Models\MessageModel;

class Dashboard extends BaseController {    
   
    public function index() {
        // Initialize models
        $studentModel = new StudentModel();
        $staffModel = new StaffModel();
        $courseModel = new CoursesModel();
        $eventModel = new EventModel();
        $paymentModel = new PaymentModel();
        $academicYearModel = new AcademicYearModel();
        $blogModel = new BlogModel();

        // Get payment data for charts, grouped by date and currency
        $payments = $paymentModel->select("DATE(payments.pmtRecDate) as payment_date, requirementstable.reqCurrency as currency, SUM(payments.pmtAmt) as total_amount")
                                ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                ->where('payments.pmtRecDate >=', date('Y-m-d', strtotime('-30 days')))
                                ->groupBy("DATE(payments.pmtRecDate), requirementstable.reqCurrency")
                                ->orderBy('payment_date', 'ASC')
                                ->findAll();

        // Prepare chart data for LRD and USD
        $paymentDates = [];
        $paymentAmountsLRD = [];
        $paymentAmountsUSD = [];

        // Initialize arrays for the last 30 days
        $dateRange = [];
        $startDate = new \DateTime(date('Y-m-d', strtotime('-30 days')));
        $endDate = new \DateTime(date('Y-m-d'));
        while ($startDate <= $endDate) {
            $dateStr = $startDate->format('Y-m-d');
            $dateRange[$dateStr] = ['LRD' => 0, 'USD' => 0];
            $paymentDates[] = date('M j', strtotime($dateStr));
            $startDate->modify('+1 day');
        }

        // Populate amounts by date and currency
        foreach ($payments as $payment) {
            $date = date('Y-m-d', strtotime($payment['payment_date']));
            $currency = $payment['currency'];
            if (isset($dateRange[$date])) {
                $dateRange[$date][$currency] = floatval($payment['total_amount']);
            }
        }

        // Convert to chart-friendly format
        foreach ($dateRange as $amounts) {
            $paymentAmountsLRD[] = $amounts['LRD'];
            $paymentAmountsUSD[] = $amounts['USD'];
        }

        // Calculate total payments for LRD and USD
        $totalPaymentsLRD = $paymentModel->selectSum('payments.pmtAmt', 'total')
                                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                        ->where('requirementstable.reqCurrency', 'LRD')
                                        ->first()['total'] ?? 0;
        $totalPaymentsUSD = $paymentModel->selectSum('payments.pmtAmt', 'total')
                                        ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                        ->where('requirementstable.reqCurrency', 'USD')
                                        ->first()['total'] ?? 0;

        // Calculate total and vocational courses
        $totalVocationalCourses = $courseModel->countAllResults();

        // Get counts for dashboard cards
        $data = [
            'totalStudents' => $studentModel->countAll(),
            'totalStaff' => $staffModel->countAll(),
            'totalVocationalCourses' => $totalVocationalCourses,
            'totalEvents' => $eventModel->countAll(),
            'totalPaymentsLRD' => $totalPaymentsLRD,
            'totalPaymentsUSD' => $totalPaymentsUSD,
            'totalBlogPosts' => $blogModel->countAll(),
            
            // Get recent records
            'recentStudents' => $studentModel->join('gradeclasses', 'gradeclasses.classId = students_table.studClass')->orderBy('studCreatedAt', 'DESC')->findAll(8),
            'upcomingEvents' => $eventModel->where('eventDate >=', date('Y-m-d'))->orderBy('eventDate', 'ASC')->limit(5)->find(),
            'recentPayments' => $paymentModel
                                            ->select('payments.*, students_table.*, requirementstable.reqName, requirementstable.reqCurrency, team.fullName')
                                            ->join('students_table', 'students_table.studentId = payments.pmtStudId')
                                            ->join('team', 'team.id = payments.pmtRecBy')
                                            ->join('requirementstable', 'requirementstable.reqId = payments.pmtReqId')
                                            ->orderBy('pmtRecDate', 'DESC')->findAll(50),
            
            // Chart data
            'paymentDates' => $paymentDates,
            'paymentAmountsLRD' => $paymentAmountsLRD,
            'paymentAmountsUSD' => $paymentAmountsUSD,
            
            // Pass link for navigation
            'passLink' => "dashboard",
            
            // Current academic year
            'currentAcademicYear' => $academicYearModel->orderBy('academicYearId', 'DESC')->first()
        ];

        return view("dashboard/index", $data);
    }
}