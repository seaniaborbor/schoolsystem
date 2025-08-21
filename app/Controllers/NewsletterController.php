<?php

namespace App\Controllers;

use App\Models\NewsletterModel;
use CodeIgniter\Controller;

class NewsletterController extends BaseController
{
    protected $newsletterModel;

    public function __construct()
    {
        helper(['text', 'form', 'url']);
        $this->newsletterModel = new NewsletterModel();
    }

    /**
     * Subscribe a user to the newsletter
     */
    public function subscribe()
    {
        $email_to_save = trim($this->request->getPost('email'));

        // Validate email format
        if (!filter_var($email_to_save, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Invalid email address. Please enter a valid email.');
        }

        // Prevent duplicates
        if ($this->newsletterModel->where('email', $email_to_save)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'This email is already subscribed to our newsletter.');
        }

        // Generate secure verification token
        $verificationCode = random_string('alnum', 72);

        // Create verification link
        $verificationLink = base_url('verify-email/' . $verificationCode);

        // Build email message
        $message = "
            <p>Hi there,</p>
            <p>Thanks for signing up! Please verify your email address by clicking the link below:</p>
            <p><a href='{$verificationLink}'>Verify My Email</a></p>
            <p>If you didn’t subscribe, you can safely ignore this email.</p>
            <p>Best regards,<br><strong>Christiana Bedell Preparatory School</strong></p>
            <p><small>This is an automated message. Please do not reply.</small></p>
        ";

        // Configure email
        $email = \Config\Services::email();
        $email->setFrom("noreply@christianabedellprep.com", "Christiana Bedell Prep School");
        $email->setTo($email_to_save);
        $email->setSubject('Confirm Your Email Address');
        $email->setMessage($message);

        // Send email
        if ($email->send()) {
            // Save subscriber with token
            if ($this->newsletterModel->insert([
                'email' => $email_to_save,
                'token' => $verificationCode,
                'emailVerified' => 0,
            ])) {
                return redirect()->back()->with('success', 'Thank you for subscribing! Please check your email to verify your account.');
            } else {
                return redirect()->back()->with('error', 'Failed to save your subscription. Please try again later.');
            }
        } else {
            log_message('error', 'Email failed: ' . print_r($email->printDebugger(['headers']), true));
            return redirect()->back()->with('error', 'Failed to send verification email. Please try again.');
        }
    }

    /**
     * Verify a subscriber’s email using the token
     */
    public function verify_email($token = null)
    {
        if (empty($token)) {
            return redirect()->to('/')->with('error', 'The page you requested does not exist.');
        }

        $subscriber = $this->newsletterModel->where('token', $token)->first();

        if (!$subscriber) {
            return redirect()->to('/')->with('error', 'Invalid or expired verification token.');
        }

        if (!empty($subscriber['emailVerified']) && $subscriber['emailVerified'] == 1) {
            return redirect()->to('/')->with('info', 'Your email is already verified.');
        }

        $this->newsletterModel->update($subscriber['id'], [
            'emailVerified' => 1,
            'token' => null, // remove token after verification
        ]);

        return redirect()->to('/')->with('success', 'Your email has been successfully verified!');
    }

    /**
     * View all subscribers (Admin Only)
     */
    public function view_subscribers()
    {
        $session = session();
        $user = $session->get('userData');

        // Prevent unauthorized access
        if (!$user || ($user['userRole'] !== "SUDO")) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $data['subscribers'] = $this->newsletterModel->findAll();
        $data['passLink'] = 'subscribers';

        return view("dashboard/subscribers", $data);
    }

    /**
     * Delete a subscriber (Admin Only)
     */
    public function delete_subscriber($id = null)
    {
        $session = session();
        $user = $session->get('userData');

        // Prevent unauthorized access
        if (!$user || ($user['userRole'] !== "SUDO")) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        if (empty($id) || !$this->newsletterModel->find($id)) {
            return redirect()->to('/dashboard/subscribers')->with('error', 'Subscriber not found.');
        }

        if ($this->newsletterModel->delete($id)) {
            return redirect()->to('/dashboard/subscribers')->with('success', 'Subscriber deleted successfully.');
        } else {
            return redirect()->to('/dashboard/subscribers')->with('error', 'Failed to delete subscriber. Please try again.');
        }
    }
}
