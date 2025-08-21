<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventController extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new EventModel();
        helper("form", 'text');
        $this->checkAccess();

    }
public function index()
{
    // Number of events per page
    $perPage = 6; 
    
    // Get current page from query string
    $currentPage = $this->request->getVar('page_events') ?? 1;
    
    // Query events with pagination
    $data['events'] = $this->eventModel
        ->orderBy('eventId', 'DESC')
        ->paginate($perPage, 'events', $currentPage); // Changed group name to 'events'
    
    // Set pagination
    $data['pager'] = $this->eventModel->pager;
    $data['passLink'] = "events";
    
    return view('dashboard/events', $data);
}

    // Create a new event
    public function create()
    {
        $rules = [
            'eventTitle'    => 'required|max_length[255]',
            'eventTime'     => 'required',
            'eventDate'     => 'required|valid_date',
            'eventSubject'  => 'required|max_length[255]',
            'eventDetail'   => 'required|string',
            'eventVenue'   => 'required|string',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'eventTitle'     => $this->request->getPost('eventTitle'),
            'eventTime'      => $this->request->getPost('eventTime'),
            'eventDate'      => $this->request->getPost('eventDate'),
            'eventSubject'   => $this->request->getPost('eventSubject'),
            'eventDetail'    => $this->request->getPost('eventDetail'),
            'eventVenue'    => $this->request->getPost('eventVenue'),
        ];

        if($this->eventModel->insert($data)){
            return redirect()->to('/dashboard/events')->with('success', 'Event created successfully');
        }else{
            return redirect()->to('/dashboard/events')->with('error', 'An error occured while trying to publish this event');
        }
        
    }


    // view an event

    public function view($eventId){
        $data['passLink'] = "events";

        $data['event'] = $this->eventModel->find($eventId);
        if(!$data['event']){
            return redirect()->to('/dashboard/events')->with('error', 'The event data you requested is not found. Try Again');
        }

         return view('dashboard/view_an_event', $data);
    }


 public function update($eventId)
    {
        
        

        $rules = [
            'eventTitle'   => 'required|min_length[3]',
            'eventDate'    => 'required|valid_date',
            'eventTime'    => 'required',
            'eventVenue'   => 'required',
            'eventSubject' => 'required',
            'eventDetail'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = $this->eventModel->find($eventId);

        if(!$data){
            return redirect()->to('/dashboard/events')->with('error', 'The event data you requested is not found. Try Again');
        }else{
            $data = [
            'eventTitle'   => $this->request->getPost('eventTitle'),
            'eventDate'    => $this->request->getPost('eventDate'),
            'eventTime'    => $this->request->getPost('eventTime'),
            'eventVenue'   => $this->request->getPost('eventVenue'),
            'eventSubject' => $this->request->getPost('eventSubject'),
            'eventDetail'  => $this->request->getPost('eventDetail'),
            ];

            if($this->eventModel->update($eventId, $data)){
                return redirect()->to('/dashboard/events')->with('success', 'Event updated successfully.');
            }else{
                return redirect()->to('/dashboard/events')->with('error', 'An error occured while trying to update this event');
            }

        }


    }


    // delete an event

    public function delete($id)
        {
            

            $event = $this->eventModel->find($id);
            if (!$event) {
                return redirect()->to('/dashboard/events')->with('error', 'Event not found.');
            }

            $this->eventModel->delete($id);

            return redirect()->to('/dashboard/events')->with('success', 'Event deleted successfully.');
        }




 private function checkAccess()
    {
        $session = session();
        $user = $session->get('userData');

        // Redirect if user role is not MED
        if (!$user || ($user['userRole'] !== "MED" && $user['userRole'] !== "SUDO")) {
            header('Location: ' . base_url('/dashboard'));
            session()->setFlashdata('error', 'You are not allowed to access this route');
            exit();
        }
    }

}