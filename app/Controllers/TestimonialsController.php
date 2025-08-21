<?php namespace App\Controllers;

use App\Models\TestimonialsModel;

class TestimonialsController extends BaseController
{
    protected $testimonialModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->testimonialModel = new TestimonialsModel();
        $this->checkAccess();

    }

    public function index()
    {
        $data = [
            'passLink' => 'testimonials',
            'userData' => session()->get('userData'),
        ];

        // Pagination
        $perPage = 6;
        $data['all_testimonials'] = $this->testimonialModel
            ->orderBy('id', 'DESC')
            ->paginate($perPage);
        $data['pager'] = $this->testimonialModel->pager;

        // Validation
        $rules = $this->getValidationRules();

        if ($this->request->getMethod() === 'post') {
            if ($this->validate($rules)) {
                $file = $this->request->getFile('customer_pic');
                $newName = $file->getRandomName();

                if (!$file->move('public_assets/img/testimonials/', $newName)) {
                    return redirect()->back()->with('error', 'Failed to upload image');
                }

                $formData = [
                    'customer_name' => $this->request->getPost('customer_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                    'customer_title' => $this->request->getPost('customer_title', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                    'customer_testimoney' => $this->request->getPost('customer_testimoney'),
                    'customer_pic' => $newName,
                ];

                if ($this->testimonialModel->save($formData)) {
                    return redirect()->to('/dashboard/testimonials')->with('success', 'Testimonial published successfully.');
                }

                return redirect()->back()->with('error', 'Failed to save testimonial.');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('dashboard/testimonials', $data);
    }

    public function edit($id)
    {
        if (!is_numeric($id)) {
            return redirect()->to('/dashboard/testimonials')->with('error', 'Invalid ID');
        }

        $testimonial = $this->testimonialModel->find($id);
        if (!$testimonial) {
            return redirect()->to('/dashboard/testimonials')->with('error', 'Testimonial not found');
        }

        $data = [
            'passLink' => 'testimonials',
            'userData' => session()->get('userData'),
            'a_testimonial' => $testimonial,
        ];

        $rules = $this->getValidationRules(false); // false = image optional
        $updateImage = false;

        $file = $this->request->getFile('customer_pic');
        if ($file && $file->isValid()) {
            $rules['customer_pic'] = $this->getImageRules();
            $updateImage = true;
        }

        if ($this->request->getMethod() === 'post') {
            if ($this->validate($rules)) {
                if ($updateImage) {
                    $newName = $file->getRandomName();
                    if (!$file->move('public_assets/img/testimonials/', $newName)) {
                        return redirect()->back()->with('error', 'Image upload failed');
                    }
                    $testimonial['customer_pic'] = $newName;
                }

                $testimonial['customer_name'] = $this->request->getPost('customer_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $testimonial['customer_title'] = $this->request->getPost('customer_title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $testimonial['customer_testimoney'] = $this->request->getPost('customer_testimoney');

                if ($this->testimonialModel->update($id, $testimonial)) {
                    return redirect()->to('/dashboard/testimonials')->with('success', 'Testimonial updated successfully.');
                }

                return redirect()->back()->with('error', 'Failed to update testimonial.');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('dashboard/edit_testimonial', $data);
    }

    public function delete($id)
    {
        if (!is_numeric($id)) {
            return redirect()->to('/dashboard/testimonials')->with('error', 'Invalid ID');
        }

        $testimonial = $this->testimonialModel->find($id);
        if (!$testimonial) {
            return redirect()->to('/dashboard/testimonials')->with('error', 'Testimonial not found');
        }

        if ($this->testimonialModel->delete($id)) {
            return redirect()->to('/dashboard/testimonials')->with('success', 'Testimonial deleted');
        }

        return redirect()->to('/dashboard/testimonials')->with('error', 'Delete failed');
    }

    // === Reusable Validation Rules ===
    private function getValidationRules(bool $requireImage = true): array
    {
        $rules = [
            'customer_name' => [
                'rules' => 'required',
                'errors' => ['required' => 'Customer name is required']
            ],
            'customer_title' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Title is required',
                    'max_length' => 'Title must be less than 100 characters',
                ]
            ],
            'customer_testimoney' => [
                'rules' => 'required|min_length[50]|max_length[600]',
                'errors' => [
                    'required' => 'Testimonial content is required',
                    'min_length' => 'Content must be at least 50 characters',
                    'max_length' => 'Content must be under 600 characters',
                ]
            ]
        ];

        if ($requireImage) {
            $rules['customer_pic'] = $this->getImageRules();
        }

        return $rules;
    }

    private function getImageRules(): array
    {
        return [
            'rules' => 'uploaded[customer_pic]|max_size[customer_pic,6024]|is_image[customer_pic]|mime_in[customer_pic,image/jpeg,image/jpg,image/png]',
            'errors' => [
                'uploaded' => 'Profile image is required',
                'max_size' => 'Image is too large',
                'is_image' => 'Only image files allowed',
                'mime_in' => 'Only jpeg/jpg/png allowed'
            ]
        ];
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
