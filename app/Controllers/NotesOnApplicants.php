<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminStudNoteModel;

class NotesOnApplicants extends BaseController
{
    public function index()
    {
        $noteModel = new AdminStudNoteModel();
        $data['notes'] = $model->findAll();
        return view('notes/index', $data);
    }


    public function addNote($id)
    {
    
        echo "In the  add notes ";
          $validation = \Config\Services::validation();

        $rules = [
            'applicantIdNum' => 'required|numeric',
            'noteContent'    => 'required|string|min_length[3]',
        ];

        if (! $this->validate($rules)) {
    // Print validation errors
                return redirect()->back()->with("error", "The Note content was blank");
            }


        $userData = session()->get('userData');


      
        $noteModel = new AdminStudNoteModel();

        if ($noteModel->insert([
            'noteContent'    => $this->request->getPost('noteContent'),
            'noteCreatedBy'  => $userData['email'],
            'applicantIdNum' => $this->request->getPost('applicantIdNum')
        ])) {
            return redirect()->back()->with('success', 'Note created successfully');
        }else{
            return redirect()->back()->with('error', 'Failed to add note');
        }

}

public function edit($id)
{
    $model = new AdminStudNoteModel();
    $data['note'] = $model->find($id);
    return view('notes/edit', $data);
}



    public function deleteNote($id)
    {
                $noteModel = new AdminStudNoteModel();

        if($noteModel->delete($id)){
            return redirect()->back()->with("success", 'Note Deleted successfully');
        }else{
            return redirect()->back()->with("error", 'Failed to delete note');
        };
    }
}
