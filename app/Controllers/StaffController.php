<?php

namespace App\Controllers;

use App\Models\StaffModel;
use CodeIgniter\Controller;

class StaffController extends Controller
{
    protected $staffModel;

    public function __construct()
    {
        $this->staffModel = new StaffModel();
        helper(['form', 'url']);
    }

    // =======================
    // LIST + CREATE NEW STAFF
    // =======================
    public function index()
    {
        $data['active_staff'] = $this->staffModel->where('staffStatus', 'Active')->findAll();
        $this->staffModel->resetQuery(); // ✅ clear previous WHERE clause
       $data['dismissed_staff'] = $this->staffModel->where('staffStatus !=', 'Active')->findAll();

        $data['passLink'] = "staff";

        if ($this->request->getMethod() === 'post') {
            // Validation rules
            $rules = [
                        'fullName' => [
                            'rules'  => 'required|min_length[3]|max_length[100]',
                            'errors' => [
                                'required'   => 'Full name is required.',
                                'min_length' => 'Full name must be at least 3 characters.',
                                'max_length' => 'Full name cannot exceed 100 characters.'
                            ]
                        ],
                        'email' => [
                            'rules'  => "required|valid_email|is_unique[staff.email]",
                            'errors' => [
                                'required'    => 'Email address is required.',
                                'valid_email' => 'Please enter a valid email address.',
                                'is_unique'   => 'This email is already in use.'
                            ]
                        ],
                        'staff_phone' => [
                            'rules'  => 'permit_empty|min_length[7]|max_length[20]',
                            'errors' => [
                                'min_length' => 'Phone number must be at least 7 digits.',
                                'max_length' => 'Phone number cannot exceed 20 digits.'
                            ]
                        ],
                        'position' => [
                            'rules'  => 'required|min_length[2]|max_length[100]',
                            'errors' => [
                                'required'   => 'Position is required.',
                                'min_length' => 'Position must be at least 2 characters.',
                                'max_length' => 'Position cannot exceed 100 characters.'
                            ]
                        ],
                        'posCategory' => [
                            'rules'  => 'required',
                            'errors' => [
                                'required' => 'Please select a position category.'
                            ]
                        ],
                        'staffStatus' => [
                            'rules'  => 'required',
                            'errors' => [
                                'required' => 'Please select a staff status.'
                            ]
                        ],
                        'qualification' => [
                            'rules'  => 'permit_empty|max_length[100]',
                            'errors' => [
                                'max_length' => 'Qualification cannot exceed 100 characters.'
                            ]
                        ],
                        'profileSummary' => [
                            'rules'  => 'required|min_length[10]',
                            'errors' => [
                                'required'   => 'Profile summary is required.',
                                'min_length' => 'Profile summary must be at least 10 characters.'
                            ]
                        ],
                        'profileImg' => [
                            'rules'  => 'if_exist|is_image[profileImg]|max_size[profileImg,2048]',
                            'errors' => [
                                'is_image' => 'Uploaded file must be an image.',
                                'max_size' => 'Image size must not exceed 2MB.'
                            ]
                        ]
                    ];


            if(!$this->validate($rules)){
                return redirect()->back()->with('error','There was a validation error. Please look at the form, fill it out good and try again');
            }

            // Handle profile photo upload
            $img = $this->request->getFile('profileImg');
            $newName = $img->getRandomName();
            $img->move('public_assets/img/staff/', $newName);

            // Collect form data
            $formData = [
                'fullName'       => $this->request->getPost('fullName'),
                'email'          => $this->request->getPost('email'),
                'posCategory'    => $this->request->getPost('posCategory'),
                'position'       => $this->request->getPost('position'),
                'staff_phone'    => $this->request->getPost('staff_phone'),
                'staffStatus'    => $this->request->getPost('staffStatus'),
                'qualification'  => $this->request->getPost('qualification'),
                'profileSummary' => $this->request->getPost('profileSummary'),
                'profileImg'     => $newName
            ];

            $this->staffModel->save($formData);
            return redirect()->to('/dashboard/staff')->with('success', 'Staff added successfully!');
        }

        return view('dashboard/staff', $data);
    }

    // ============
    // EDIT STAFF
    // ============
    public function edit($id)
    {
        $data['passLink'] = "staff";
        $data['staff_data'] = $this->staffModel->where('id', $id)->first();

        if (! $data['staff_data']) {
            return redirect()->to('/dashboard/staff')->with('error', 'Staff not found.');
        }

        // print_r($data['staff']);
        // exit();

        return view('dashboard/edit_staff_profile', $data);
    }

    // ===============
    // UPDATE STAFF
    // ===============
    public function update($id)
    {
        $staff = $this->staffModel->find($id);
        if (! $staff) {
            return redirect()->to('/dashboard/staff')->with('error', 'Staff not found.');
        }

    // Validation rules
    $validationRules = [
        'fullName' => [
        'rules'  => 'required|min_length[3]|max_length[100]',
        'errors' => [
            'required'   => 'Full name is required.',
            'min_length' => 'Full name must be at least 3 characters.',
            'max_length' => 'Full name cannot exceed 100 characters.'
        ]
        ],
        'email' => [
        'rules'  => "required|valid_email|is_unique[staff.email,id,{$id}]",
        'errors' => [
            'required'    => 'Email address is required.',
            'valid_email' => 'Please enter a valid email address.',
            'is_unique'   => 'This email is already in use.'
        ]
        ],
        'staff_phone' => [
        'rules'  => 'permit_empty|min_length[7]|max_length[20]',
        'errors' => [
            'min_length' => 'Phone number must be at least 7 digits.',
            'max_length' => 'Phone number cannot exceed 20 digits.'
        ]
        ],
        'position' => [
        'rules'  => 'required|min_length[2]|max_length[100]',
        'errors' => [
            'required'   => 'Position is required.',
            'min_length' => 'Position must be at least 2 characters.',
            'max_length' => 'Position cannot exceed 100 characters.'
        ]
        ],
        'posCategory' => [
        'rules'  => 'required',
        'errors' => [
            'required' => 'Please select a position category.'
        ]
        ],
        'staffStatus' => [
        'rules'  => 'required',
        'errors' => [
            'required' => 'Please select a staff status.'
        ]
        ],
        'qualification' => [
        'rules'  => 'permit_empty|max_length[100]',
        'errors' => [
            'max_length' => 'Qualification cannot exceed 100 characters.'
        ]
        ],
        'profileSummary' => [
        'rules'  => 'required|min_length[10]',
        'errors' => [
            'required'   => 'Profile summary is required.',
            'min_length' => 'Profile summary must be at least 10 characters.'
        ]
        ],
        'profileImg' => [
        'rules'  => 'if_exist|is_image[profileImg]|max_size[profileImg,2048]',
        'errors' => [
            'is_image' => 'Uploaded file must be an image.',
            'max_size' => 'Image size must not exceed 2MB.'
        ]
        ]
    ];

    if (!$this->validate($validationRules)) {
        return redirect()->back()->withInput()->with('error', 'There was a validation error. Please check the form and try again.');
    }

        // Handle image (optional)
        $img = $this->request->getFile('profileImg');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move('public_assets/img/staff/', $newName);

            // Delete old file if exists
            if ($staff['profileImg'] && file_exists('public_assets/img/staff/' . $staff['profileImg'])) {
                unlink('public_assets/img/staff/' . $staff['profileImg']);
            }

            $staff['profileImg'] = $newName;
        }

        // Update fields
        $staff['fullName']       = $this->request->getPost('fullName');
        $staff['email']          = $this->request->getPost('email');
        $staff['posCategory']    = $this->request->getPost('posCategory');
        $staff['position']       = $this->request->getPost('position');
        $staff['staff_phone']    = $this->request->getPost('staff_phone');
        $staff['staffStatus']    = $this->request->getPost('staffStatus');
        $staff['qualification']  = $this->request->getPost('qualification');
        $staff['profileSummary'] = $this->request->getPost('profileSummary');

        $this->staffModel->save($staff);
        return redirect()->to('/dashboard/staff')->with('success', 'Staff updated successfully!');
    }

    // ===============
    // DELETE STAFF
    // ===============
    public function delete($id)
    {
        $staff = $this->staffModel->find($id);
        if (! $staff) {
            return redirect()->to('/dashboard/staff')->with('error', 'Staff not found.');
        }

        // Delete profile image if exists
        if ($staff['profileImg'] && file_exists('public_assets/img/staff/' . $staff['profileImg'])) {
            unlink('public_assets/img/staff/' . $staff['profileImg']);
        }

        $this->staffModel->delete($id);
        return redirect()->to('/dashboard/staff')->with('success', 'Staff deleted successfully!');
    }
}
