<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentFolderModel;

class StudentFolderController extends BaseController
{
    protected $studentFolderModel;

    public function __construct()
    {
        $this->studentFolderModel = new StudentFolderModel();
    }

   
   public function store()
        {
            $validationRules = [
                'fileContent' => [
                    'label' => 'File Content',
                    'rules' => 'required|string',
                    'errors' => [
                        'required' => 'File content is required.',
                        'string' => 'File content must be a valid string.',
                    ]
                ],
                'fileStudId' => [
                    'rules' => 'required|string',
                ]
            ];

            if (!$this->validate($validationRules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $this->studentFolderModel->save([
                'fileContent' => $this->request->getPost('fileContent'),
                'fileStudId' => $this->request->getPost('fileStudId'),
                'fileCreatedAt' => date('Y-m-d H:i:s'),
                'fileContentCreatedBy' => session()->get('userData')['id'],
                'fileLastModifiedAt' => date('Y-m-d H:i:s'),
            ]);

            return redirect()->back()->with('success', 'File saved successfully.');
        }


    // DELETE: Remove file
    public function delete($id)
    {
        $this->studentFolderModel->delete($id);
        return redirect()->to('/student-folder');
    }
}
