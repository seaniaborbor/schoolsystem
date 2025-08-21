<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\BlogModel;
use CodeIgniter\Controller;

class BlogController extends BaseController
{
    protected $blogModel;
    protected $categoryModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
        $this->checkAccess();
    }

    // Dashboard for managing blog posts
    public function index()
    {
        $data = [
            'passLink' => 'blog',
            'userData' => session()->get('userData'),
        ];

        // Pagination
        $perPage = 5;
        $data['all_blogs'] = $this->blogModel->orderBy('id', 'DESC')->paginate($perPage);
        $data['pager'] = $this->blogModel->pager;
        $data['all_categories'] = $this->categoryModel->findAll();

        // Handle blog submission
        if ($this->request->getMethod() === 'post') {
            $rules = $this->getValidationRules();

            if ($this->validate($rules)) {
                $formData = [
                    'title' => $this->request->getPost('title', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                    'postbody' => $this->request->getPost('postbody'),
                    'category' => $this->request->getPost('category'),
                    'createdBy' => session()->get('userData')['id'],
                ];

                $image = $this->request->getFile('featureImg');
                if ($image && $image->isValid()) {
                    $newName = $image->getRandomName();
                    if (!$image->move('public_assets/img/blog/', $newName)) {
                        return redirect()->back()->with('error', 'Image upload failed');
                    }
                    $formData['featureImg'] = $newName;
                }

                if ($this->blogModel->save($formData)) {
                    // Notify verified subscribers
                    $newsletterModel = new \App\Models\NewsletterModel();
                    $subscribers = $newsletterModel->where('emailVerified', 1)->findAll();
                    $total_mail = 0;

                    

                    if (!empty($subscribers)) {
                        $postId = $this->blogModel->orderBy('id', 'DESC')->first()['id'];
                        $postUrl = base_url('news/' . $postId);
                        $postTitle = $formData['title'];
                        $featureImg = $formData['featureImg'] ? base_url('public_assets/img/blog/' . $formData['featureImg']) : base_url('public_assets/img/default-blog.jpg');
                        // Build HTML email message
                        $message = "
                            <p>Dear Subscriber,</p>
                            <p>We’re excited to share a new blog post from Christiana Bedell Preparatory School!</p>
                            <h4><a href='{$postUrl}'>{$postTitle}</a></h4>
                            <p><img src='{$featureImg}' alt='Blog Image' style='max-width: 100%; height: auto;'></p>
                            <p>Click the link above to read the full article and stay updated with our latest news.</p>
                            <p>Best regards,<br><strong>Christiana Bedell Preparatory School</strong></p>
                            <p><small>This is an automated message. Please do not reply.</small></p>
                        ";

                        // Configure email
                        $email = \Config\Services::email();
                        $email->setFrom('noreply@christianabedellprep.com', 'Christiana Bedell Preparatory School');
                        $email->setSubject('New Blog Post: ' . $postTitle);

                        foreach ($subscribers as $subscriber) {
                            $email->setTo($subscriber['email']);
                            $email->setMessage($message);
                            if ($email->send()) {
                                $total_mail++;
                            } else {
                                log_message('error', 'Failed to send blog notification to ' . $subscriber['email'] . ': ' . print_r($email->printDebugger(['headers']), true));
                            }
                        }
                    }

                    return redirect()->to('/dashboard/blog')->with('success', 'Blog post created. Newsletter sent to ' . $total_mail . ' verified subscribers.');
                } else {
                    return redirect()->back()->with('error', 'Failed to save blog');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('dashboard/blog', $data);
    }

    // Show and update blog post
    public function edit($id)
    {
        if (!is_numeric($id)) {
            return redirect()->to('/dashboard/blog')->with('error', 'Invalid ID');
        }

        $data = [
            'passLink' => 'blog',
            'userData' => session()->get('userData'),
            'blog_data' => $this->blogModel->find($id),
            'all_categories' => $this->categoryModel->findAll(),
        ];

        if (!$data['blog_data']) {
            return redirect()->to('/dashboard/blog')->with('error', 'Blog not found');
        }

        if ($this->request->getMethod() === 'post') {
            $rules = $this->getValidationRules(false); // false = image not required
            $image = $this->request->getFile('featureImg');

            if ($image && $image->isValid()) {
                $rules['featureImg'] = $this->getImageRules();
            }

            if ($this->validate($rules)) {
                $formData = [
                    'title' => $this->request->getPost('title', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                    'postbody' => $this->request->getPost('postbody'),
                    'category' => $this->request->getPost('category'),
                ];

                if ($image && $image->isValid()) {
                    $newName = $image->getRandomName();
                    if (!$image->move('public_assets/img/blog/', $newName)) {
                        return redirect()->back()->with('error', 'Image upload failed');
                    }
                    $formData['featureImg'] = $newName;
                }

                if ($this->blogModel->update($id, $formData)) {
                    return redirect()->to('/dashboard/blog')->with('success', 'Blog post updated');
                } else {
                    return redirect()->back()->with('error', 'Failed to update blog');
                }
            } else {
                $data['validation'] = $this->validator;
            }
        }

        return view('dashboard/edit_blog', $data);
    }

    // Delete blog post
    public function delete($id)
    {
        if (!is_numeric($id)) {
            return redirect()->to('/dashboard/blog')->with('error', 'Invalid parameter');
        }

        $blog = $this->blogModel->find($id);
        if (!$blog) {
            return redirect()->to('/dashboard/blog')->with('error', 'Blog not found');
        }

        if ($this->blogModel->delete($id)) {
            return redirect()->to('/dashboard/blog')->with('success', 'Blog post deleted');
        }

        return redirect()->to('/dashboard/blog')->with('error', 'Failed to delete blog');
    }

    // Reusable validation rules
    private function getValidationRules($requireImage = true): array
    {
        $rules = [
            'title' => [
                'rules' => 'required|min_length[6]|max_length[100]',
                'errors' => [
                    'required' => 'Headline is required',
                    'min_length' => 'Title is too short',
                    'max_length' => 'Title is too long',
                ]
            ],
            'postbody' => [
                'rules' => 'required|min_length[200]|max_length[5000]',
                'errors' => [
                    'required' => 'Content is required',
                    'min_length' => 'Content too short',
                    'max_length' => 'Content too long',
                ]
            ],
            'category' => [
                'rules' => 'required|min_length[1]|max_length[50]',
                'errors' => [
                    'required' => 'Category is required',
                ]
            ]
        ];

        if ($requireImage) {
            $rules['featureImg'] = $this->getImageRules();
        }

        return $rules;
    }

    // Reusable image validation rule
    private function getImageRules(): array
    {
        return [
            'rules' => 'uploaded[featureImg]|max_size[featureImg,6024]|is_image[featureImg]|mime_in[featureImg,image/jpeg,image/jpg,image/png]',
            'errors' => [
                'uploaded' => 'Feature image is required',
                'max_size' => 'Image too large',
                'is_image' => 'File must be an image',
                'mime_in' => 'Image must be jpeg, jpg, or png',
            ]
        ];
    }

    private function checkAccess()
    {
        $session = session();
        $user = $session->get('userData');

        // Redirect if user role is not MED or SUDO
        if (!$user || ($user['userRole'] !== "MED" && $user['userRole'] !== "SUDO")) {
            header('Location: ' . base_url('/dashboard'));
            session()->setFlashdata('error', 'You are not allowed to access this route');
            exit();
        }
    }
}