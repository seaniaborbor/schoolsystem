<?php namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->categoryModel = new CategoryModel();
        $this->checkAccess();

    }

    public function index()
    {
        $data = [];
        $data['passLink'] = "category";
        $data['userData'] = session()->get('userData');

        // Pagination
        $data['all_categories'] = $this->categoryModel
            ->orderBy('id', 'DESC')
            ->paginate(10); // 10 items per page

        $data['pager'] = $this->categoryModel->pager;

        // Validation Rules
        $validationRules = [
            'post_category' => [
                'rules' => 'required|is_unique[categories.post_category]',
                'label' => 'Post Category',
                'errors' => [
                    'required' => 'Please enter a post category',
                    'is_unique' => 'This category is already entered, try another please.',
                ]
            ],
            'description' => [
                'rules' => 'required|min_length[20]',
                'label' => 'Post Description',
                'errors' => [
                    'required' => 'You must provide vivid description of the post category',
                    'min_length' => 'The description cannot be less than 20 characters',
                ]
            ]
        ];

        // If form is submitted
        if ($this->request->getMethod() === 'post') {
            $data['passLink'] = "category";

            if ($this->validate($validationRules)) {
                $formData = [
                    'post_category' => esc($this->request->getVar('post_category')),
                    'description' => esc($this->request->getVar('description')),
                ];

                if ($this->categoryModel->save($formData)) {
                    return redirect()->to('/dashboard/category')
                        ->with('success', 'You successfully added a category');
                } else {
                    return redirect()->back()->with('error', 'Something went wrong. Please try again.');
                }
            } else {
                $data['category_validation'] = $this->validator;
            }
        }

        return view('dashboard/categories', $data);
    }


    // delete a category
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->back()->with('error', 'Category not found');
        }

        // check if the user is SUDO user 
        if (session()->get('userData')['userRole'] !== 'SUDO') {
            return redirect()->back()->with('error', 'You do not have permission to delete this category');
        }

        if ($this->categoryModel->delete($id)) {
            return redirect()->to('/dashboard/category')
                ->with('success', 'Category deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete category. Please try again.');
        }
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
