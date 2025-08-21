<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PinModel;

class PinController extends BaseController
{
    protected $schoolSetting;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->checkAccess();
    }

    public function change_pin()
{
    // echo password_hash('123456', PASSWORD_DEFAULT);
    // exit();
    $ruleRules = [
        'pin' => [
            'label' => 'Old Pin',
            'rules' => 'required|min_length[5]',
            'errors' => [
                'required'   => 'The pin is required',
                'min_length' => 'The pin minimum length is 5'
            ]
            ],
        'newPin' => [
            'label' => 'New Pin',
            'rules' => 'required|min_length[5]',
            'errors' => [
                'required'   => 'The pin is required',
                'min_length' => 'The pin minimum length is 5'
            ]
            ]
    ];

    if ($this->validate($ruleRules)) {
        $pin = $this->request->getPost('pin'); // the old pin provided
        $new = $this->request->getPost('newPin'); // new pin they want to switch to

        $pinModel = new PinModel();
        $oldPin   = $pinModel->find(1); // get the first row (assuming single record)
    //     print_r($oldPin);

    // exit();


        // ✅ Fix: oldPin is an array, so access column
        if ($oldPin && password_verify($pin, $oldPin['pin'])) {

            $oldPin['pin'] = password_hash($new, PASSWORD_DEFAULT);

            if ($pinModel->update(1, $oldPin)) {
                return redirect()->back()->with('success', "You successfully changed the pin.");
            } else {
                return redirect()->back()->with('error', "There was an error changing the pin, try again.");
            }
        } else {
            return redirect()->back()->with('error', "The old pin you provided is wrong.");
        }
    } else {
        return redirect()->back()->with('error', 'Validation failed. The pin must be at least 5 characters long and is required.');
    }
}



 private function checkAccess()
    {
        $session = session();
        $user = $session->get('userData');

        // Redirect if user role is not MED
        if (!$user || ($user['userRole'] !== "SUDO")) {
            header('Location: ' . base_url('/dashboard'));
            session()->setFlashdata('error', 'You are not allowed to access this route');
            exit();
        }
    }


    
}
