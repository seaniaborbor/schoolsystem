<?php
namespace App\Controllers;

use App\Models\TeamModel;
use CodeIgniter\Pager\Pager;

class TeamMemberController extends BaseController
{
    protected $teamModel;
    protected $pager;

    public function __construct()
    {
        helper(['form', 'url', 'text']);
        $this->teamModel = new TeamModel();
        $this->pager = \Config\Services::pager();
    }

    public function index()
    {
        $data = [
            'passLink' => 'team',
            'userData' => session()->get('userData'),
            'all_team' => $this->teamModel->paginate(10),
            'pager' => $this->teamModel->pager
        ];

        return view('dashboard/team', $data);
    }

    public function create()
    {
        $data = [
            'passLink' => 'team',
            'userData' => session()->get('userData')
        ];

        if ($this->request->getMethod() === 'post') {
            $validationRules = [
                'fullName' => [
                    'rules' => 'required|is_unique[team.fullName]|min_length[6]|max_length[30]',
                    'errors' => [
                        'required' => 'Full name is required.',
                        'is_unique' => 'This name is already in use.',
                        'min_length' => 'Name must be at least 6 characters.',
                        'max_length' => 'Name cannot exceed 30 characters.'
                    ]
                ],
                'email' => [
                    'rules' => 'required|valid_email|is_unique[team.email]|min_length[10]',
                    'errors' => [
                        'required' => 'Email is required.',
                        'valid_email' => 'Please provide a valid email address.',
                        'is_unique' => 'This email is already registered.',
                        'min_length' => 'Email must be at least 10 characters.'
                    ]
                ],
                'position' => [
                    'rules' => 'required|min_length[6]',
                    'errors' => [
                        'required' => 'Position is required.',
                        'min_length' => 'Position must be at least 6 characters.'
                    ]
                ],
                'userRole' => [
                    'rules' => 'required|in_list[SUDO,REG,MEDIA]',
                    'errors' => [
                        'required' => 'User role is required.',
                        'in_list' => 'Invalid user role selected.'
                    ]
                ],
                'phone' => [
                    'rules' => 'required|min_length[10]|max_length[15]',
                    'errors' => [
                        'required' => 'Phone number is required.',
                        'min_length' => 'Phone number must be at least 10 digits.',
                        'max_length' => 'Phone number cannot exceed 15 digits.'
                    ]
                ],
                'accountStatus' => [
                    'rules' => 'required|in_list[0,1]',
                    'errors' => [
                        'required' => 'Account status is required.',
                        'in_list' => 'Invalid account status selected.'
                    ]
                ],
                'profileImg' => [
                    'rules' => 'uploaded[profileImg]|max_size[profileImg,6024]|is_image[profileImg]|mime_in[profileImg,image/jpeg,image/jpg,image/png]',
                    'errors' => [
                        'uploaded' => 'Profile image is required.',
                        'max_size' => 'Image size must not exceed 6MB.',
                        'is_image' => 'File must be an image.',
                        'mime_in' => 'Image must be JPEG, JPG, or PNG.'
                    ]
                ]
            ];

            if (!$this->validate($validationRules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $profileImgFile = $this->request->getFile('profileImg');
            $newImgName = $profileImgFile->getRandomName();
            $profileImgFile->move('public_assets/img/team/', $newImgName);

            // Generate a random temporary password
            $tempPassword = "strongpassword123"; //random_string('alnum', 12);

            $formData = [
                'fullName' => esc($this->request->getPost('fullName')),
                'email' => esc($this->request->getPost('email')),
                'passwd' => password_hash($tempPassword, PASSWORD_DEFAULT),
                'position' => esc($this->request->getPost('position')),
                'phone' => esc($this->request->getPost('phone')),
                'userRole' => esc($this->request->getPost('userRole')),
                'accountStatus' => $this->request->getPost('accountStatus'),
                'profileImg' => $newImgName
            ];

            if ($this->teamModel->save($formData)) {
                return redirect()->to('/dashboard/team')->with('success', "Team member added. Email: {$formData['email']} | Temporary Password: {$tempPassword}");
            }
            return redirect()->back()->with('error', 'Failed to save team member.');
        }

        return view('dashboard/team', $data);
    }

    
  public function edit($id = null)
{
    if (empty($id) || !is_numeric($id)) {
        return redirect()->to('/dashboard/team')->with('error', 'Invalid ID');
    }

    $team_data = $this->teamModel->find($id);
    if (!$team_data) {
        return redirect()->to('/dashboard/team')->with('error', 'Team member not found');
    }

    $userData = session()->get('userData');
    $isSudo = false;
    if($userData['userRole'] === 'SUDO'){
        $isSudo = true;
    };
    
    $isOwner = false;
    if($userData['id'] == $id){
        $isOwner = true;
    };

    if (!$isSudo && !$isOwner) {
        return redirect()->to('/dashboard/team')->with('error', 'Access denied.');
    }

    if ($this->request->getMethod() === 'post') {
        $validationRules = [
            'fullName' => [
                'rules' => "required|min_length[6]|max_length[30]|is_unique[team.fullName,id,{$id}]",
                'errors' => [
                    'required' => 'Full name is required.',
                    'min_length' => 'Name must be at least 6 characters.',
                    'max_length' => 'Name cannot exceed 30 characters.',
                    'is_unique' => 'This name is already in use.'
                ]
            ],
            'email' => [
                'rules' => "required|valid_email|min_length[10]|is_unique[team.email,id,{$id}]",
                'errors' => [
                    'required' => 'Email is required.',
                    'valid_email' => 'Please provide a valid email address.',
                    'min_length' => 'Email must be at least 10 characters.',
                    'is_unique' => 'This email is already registered.'
                ]
            ],
            'position' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'Position is required.',
                    'min_length' => 'Position must be at least 6 characters.'
                ]
            ],
            'phone' => [
                'rules' => 'required|min_length[10]|max_length[15]',
                'errors' => [
                    'required' => 'Phone number is required.',
                    'min_length' => 'Phone number must be at least 10 digits.',
                    'max_length' => 'Phone number cannot exceed 15 digits.'
                ]
            ]
        ];

        // Only validate password if changing
        $newPassword = $this->request->getPost('passwd');
        if (!empty($newPassword)) {
            $validationRules['passwdOld'] = [
                'rules' => 'required|min_length[6]|max_length[50]',
                'errors' => [
                    'required' => 'Current password is required.',
                    'min_length' => 'Current password must be at least 6 characters.',
                    'max_length' => 'Current password cannot exceed 15 characters.'
                ]
            ];
            $validationRules['passwd'] = [
                'rules' => 'min_length[6]|max_length[15]',
                'errors' => [
                    'min_length' => 'New password must be at least 6 characters.',
                    'max_length' => 'New password cannot exceed 15 characters.'
                ]
            ];
        }

        // Only SUDO can edit role/status
        if ($isSudo) {
            $validationRules['userRole'] = [
                'rules' => 'required|in_list[SUDO,REG,MEDIA]',
                'errors' => [
                    'required' => 'User role is required.',
                    'in_list' => 'Invalid user role selected.'
                ]
            ];
            $validationRules['accountStatus'] = [
                'rules' => 'required|in_list[0,1]',
                'errors' => [
                    'required' => 'Account status is required.',
                    'in_list' => 'Invalid account status selected.'
                ]
            ];
        }

        // Validate
        if (!$this->validate($validationRules)) {
           return redirect()->to("/dashboard/team/edit/{$id}")->withInput()->with('errors', $this->validator->getErrors());

        }

        // Verify old password if changing
        if (!empty($newPassword) && !password_verify($this->request->getPost('passwdOld'), $team_data['passwd'])) {
            return redirect()->back()->withInput()->with('errors', ['passwdOld' => 'Incorrect current password.']);
        }

        // Prepare update data
        $formData = [
            'fullName' => esc($this->request->getPost('fullName')),
            'email' => esc($this->request->getPost('email')),
            'position' => esc($this->request->getPost('position')),
            'phone' => esc($this->request->getPost('phone'))
        ];

        if ($isSudo) {
            $formData['userRole'] = esc($this->request->getPost('userRole'));
            $formData['accountStatus'] = $this->request->getPost('accountStatus');
        }

        // Handle profile image upload
        $profileImg = $this->request->getFile('profileImg');
        if ($profileImg && $profileImg->isValid() && !$profileImg->hasMoved()) {
            $newImgName = $profileImg->getRandomName();
            $profileImg->move('public_assets/img/team/', $newImgName);
            if (!empty($team_data['profileImg']) && file_exists('public_assets/img/team/' . $team_data['profileImg'])) {
                unlink('public_assets/img/team/' . $team_data['profileImg']);
            }
            $formData['profileImg'] = $newImgName;
        }

        // Update password if provided
        if (!empty($newPassword)) {
            $formData['passwd'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        if ($this->teamModel->update($id, $formData)) {
            $msg = 'Profile updated successfully.';
            if (!empty($newPassword)) {
                $msg .= ' Password was changed.';
            }
            return redirect()->back()->with('success', $msg);
        }

        return redirect()->back()->with('error', 'Failed to update profile.');
    }

    return view('dashboard/edit_profile', [
        'passLink' => 'team',
        'userData' => $userData,
        'team_data' => $team_data
    ]);
}


    public function delete($id = null)
    {
        if (empty($id) || !is_numeric($id)) {
            return redirect()->to('/dashboard/team')->with('error', 'Invalid ID');
        }

        if (session()->get('userData')['userRole'] !== 'SUDO') {
            return redirect()->to('/dashboard/team')->with('error', 'Access denied. Only super users can delete team members.');
        }

        $team = $this->teamModel->find($id);
        if (!$team) {
            return redirect()->to('/dashboard/team')->with('error', 'Team member not found');
        }

        if (session()->get('userData')['id'] == $id) {
            return redirect()->to('/dashboard/team')->with('error', 'You cannot delete your own account.');
        }

        $team['profileImg']  = "profile_placeholder.jpg";
        $team['passwd']  = "";
        $team['accountStatus']  = 0;

        if ($this->teamModel->update($id, $team)) {
            return redirect()->to('/dashboard/team')->with('success', 'Team member deleted successfully. Only the IT Can Restore This Account');
        }
        return redirect()->to('/dashboard/team')->with('error', 'Failed to delete team member.');
    }
}