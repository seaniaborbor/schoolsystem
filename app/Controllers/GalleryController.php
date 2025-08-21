<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GalleryImageModel;

class GalleryController extends BaseController
{
    protected $galleryModel;

    public function __construct()
    {
        $this->galleryModel = new GalleryImageModel();
        $this->checkAccess();

    }

    // List all gallery images
    public function index()
    {

        $model = new GalleryImageModel();
        $data = [
         'images' => $model->paginate(6),
         'pager'  => $model->pager,
        ];
        $data['passLink'] = "gallery";

         return view('dashboard/gallery', $data);
    }

   
// $validationRules['profileImg'] = 'uploaded[profileImg]|max_size[profileImg,6024]|is_image[profileImg]|mime_in[profileImg,image/jpeg,image/jpg,image/png]';
    // Store new image
public function store()
{
    $validationRules = [
        "galImgPic" => [
            'label' => "Gallery Picture",
            'rules' => "uploaded[galImgPic]|max_size[galImgPic,6024]|is_image[galImgPic]|mime_in[galImgPic,image/jpeg,image/jpg,image/png]",
            'errors' => [
                'uploaded'  => "The gallery image is required",
                'max_size'  => "The maximum file size allowed is 6MB",
                'is_image'  => "Please upload a valid image",
                'mime_in'   => "Only JPEG, JPG, or PNG formats are allowed"
            ]
        ],
        "galImgDescription" => [
            'label' => "Gallery Image Description",
            'rules' => "required|min_length[20]|max_length[225]",
            'errors' => [
                'required'   => "Please provide a description of the image",
                'min_length' => "Description too short",
                'max_length' => "The description is too long"
            ]
        ]
    ];

    if (!$this->validate($validationRules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator);
    }

    $file = $this->request->getFile('galImgPic');

    if ($file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move('uploads/gallery/', $newName); // Path relative to public/

        $model = new \App\Models\GalleryImageModel();

        $saved = $model->save([
            'galImgPic'          => $newName,
            'galImgDescription'  => $this->request->getPost('galImgDescription'),
        ]);

        if ($saved) {
            return redirect()->to('/dashboard/gallery')->with("success", "Gallery image uploaded successfully.");
        } else {
            return redirect()->back()->withInput()->with("error", "Failed to save gallery image.");
        }
    }

    return redirect()->back()->withInput()->with("error", "Image is invalid or already moved.");
}


    // Delete image
    public function delete($id)
    {
        if($this->galleryModel->delete($id)){
            return redirect()->to('/dashboard/gallery')->with('success', "Image deleted successfully from the gallery");
        }else{
            return redirect()->to('/dashboard/gallery')->with('error', "An error occured in deleting The image");
        };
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
