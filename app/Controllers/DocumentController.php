<?php namespace App\Controllers;

use App\Models\DocumentsModel;

class DocumentController extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new DocumentsModel();
        $this->checkAccess();

    }
    
    public function index()
        {
            // Load pagination library
            $pager = \Config\Services::pager();
            
            // Get documents with pagination
           $data = [
                'title' => 'Document Management',
                'documents' => $this->model->orderBy('docId', 'DESC')->paginate(10),
                'pager' => $this->model->pager,
            ];


            $data['passLink'] = "documents";

            return view('dashboard/documents', $data);
    }

   // Handle file upload
    public function upload()
    {
        // Validation rules
        $rules = [
            'docTitle' => 'required|max_length[255]',
            'docDescription' => 'permit_empty',
            'document' => [
                'uploaded[document]',
                'mime_in[document,application/pdf]',
                'max_size[document,5120]', // 5MB max
            ]
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Get the file
        $file = $this->request->getFile('document');
        
        // Generate new name
        $newName = $file->getRandomName();
        
        // Move to uploads directory
        if ($file->isValid() && !$file->hasMoved()) {
            $file->move('public_assets/documents/', $newName);
        }
        
        // Save to database
        $data = [
            'docTitle' => $this->request->getPost('docTitle'),
            'docDescription' => $this->request->getPost('docDescription'),
            'docFile' => $newName,
            'docUploadedBy' => session()->get('user_id'), // Assuming user session
        ];
        
        $this->model->insert($data);
        
        return redirect()->to('/dashboard/documents/uploads')->with('success', 'PDF document uploaded successfully!');
    }

    public function delete($id)
{
    // Get document from database
    $document = $this->model->find($id);
    
    if (!$document) {
        return redirect()->back()
                       ->with('error', 'Document not found');
    }
    
    // Path to the uploaded file
    $filePath = WRITEPATH . 'uploads/documents/' . $document['docFile'];
    
    try {
        // Delete the file first
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Then delete the database record
        $this->model->delete($id);
        
        return redirect()->to('/dashboard/documents')
                       ->with('success', 'Document deleted successfully');
        
    } catch (\Exception $e) {
        return redirect()->back()
                       ->with('error', 'Failed to delete document: ' . $e->getMessage());
    }
}


 // Download document
    public function download($id)
    {
        $document = $this->model->find($id);
        
        if (!$document) {
            return redirect()->back()->with('error', 'Document not found');
        }
        
        $filepath = WRITEPATH . 'uploads/documents/' . $document['docFile'];
        
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'File not found');
        }
        
        return $this->response->download($filepath, null);
    }


    public function accessbility($id){
         $document = $this->model->find($id);
        
        if (!$document) {
            return redirect()->back()->with('error', 'Document not found');
        }
        $msg = "";
        if($document['docAccessbility'] == 1){
            $document['docAccessbility'] = 0;
            $msg .="The Document Accessbiblity was set to privat. Only login team members can login on this platform will be able to view this document";
        }else{
            $document['docAccessbility'] = 1;
            $msg .="The Document Accessbiblity was set to public. Anyone with the link of this document will now be able to download or view this file";

        }

        if($this->model->update($id, $document)){
            return redirect()->to('/dashboard/documents/')->with("success", $msg);
        }else{
            return redirect()->back->with("error", 'There was an error updating this document');
        }
    }


    public function view($id)
{
    $document = $this->model->find($id);
    
    if (!$document) {
        return redirect()->to('/dashboard/documents')->with('error', 'Document not found');
    }

    $data = [
        'title' => $document['docTitle'],
        'document' => $document,
        'filePath' => base_url('public_assets/documents/'.$document['docFile']),
        'fileInfo' => [
            'size' => round(filesize('public_assets/documents/'.$document['docFile']) / 1024, 1),
            'type' => pathinfo($document['docFile'], PATHINFO_EXTENSION),
            'uploadDate' => date('F j, Y \a\t g:i a', strtotime($document['docCreatedAt']))
        ],
    ];

$data['passLink'] = "documents";
$data['otherDocument'] = $this->model->orderBy('docId', 'DESC')->findAll(5);


    return view('dashboard/view_document', $data);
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