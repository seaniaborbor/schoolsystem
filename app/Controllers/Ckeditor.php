<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CKeditor extends BaseController
{
    public function upload()
{
    $file = $this->request->getFile('upload'); // CKEditor sends files under "upload"

    if (!$file || !$file->isValid() || $file->hasMoved()) {
        return $this->response->setJSON(['error' => 'Invalid file upload'])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
    }

    // Ensure uploads directory exists
    if (!is_dir(FCPATH . 'uploads')) {
        mkdir(FCPATH . 'uploads', 0777, true);
    }

    $newName = $file->getRandomName();
    $file->move(FCPATH . 'uploads/', $newName);

    // Return the file URL in CKEditor format
    return $this->response->setJSON([
        "uploaded" => 1,
        "fileName" => $newName,
        "url" => base_url('uploads/' . $newName)
    ]);
}

}
