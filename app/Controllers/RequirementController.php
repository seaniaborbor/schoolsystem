<?php namespace App\Controllers;

use App\Models\ClassesModel;
use App\Models\AcademicYearModel;
use App\Models\RequirementModel;

class RequirementController extends BaseController
{
    protected $model;
    protected $academicYear;
    protected $requirementModel;

    public function __construct()
    {
        $this->model = new ClassesModel();
        $this->academicYear = new AcademicYearModel();
        $this->requirementModel = new RequirementModel();
    }

   public function save_requirement($classId, $academicYear)
{
    $data = [];

    $validationRules = [
        'reqName.*' => [
            'label' => 'Requirement Name',
            'rules' => 'required|string',
            'errors' => [
                'required' => 'Each requirement name is required.',
                'string'   => 'Each requirement name must be a string.'
            ]
        ],
        'reqCost.*' => [
            'label' => 'Cost',
            'rules' => 'required|numeric',
            'errors' => [
                'required' => 'Each cost is required.',
                'numeric'  => 'Each cost must be a number.'
            ]
        ],
        'requirementType.*' => [
            'label' => 'Requirement Type',
            'rules' => 'required|in_list[old,new]',
            'errors' => [
                'required' => 'Each requirement type is required.',
                'in_list'  => 'Each requirement type must be either "old" or "new".'
            ]
        ],

         'reqCurrency.*' => [
            'label' => 'Currency',
            'rules' => 'required|in_list[USD,LRD]',
            'errors' => [
                'required' => 'Currency is required',
                'in_list'  => 'Each currency type must be either "USD" or "LRD".'
            ]
        ],
    ];

    if (!$this->validate($validationRules)) {
        $data['validation'] = $this->validator;
        return redirect()->back()->with("error", "There was a validation error");
    }

    $reqNames = $this->request->getPost('reqName');
    $reqCosts = $this->request->getPost('reqCost');
    $requirementTypes = $this->request->getPost('requirementType');
    $reqCurrency = $this->request->getPost('reqCurrency');

    $saveData = [];

    foreach ($reqNames as $index => $name) {
        $saveData[] = [
            'reqClassId'      => $classId,
            'reqYear'         => $academicYear,
            'reqName'         => $name,
            'reqCost'         => $reqCosts[$index],
            'reqCurrency'         => $reqCurrency[$index],
            'requirementType' => strtolower($requirementTypes[$index]),
        ];
    }

    if ($this->requirementModel->insertBatch($saveData)) {
        return redirect()->back()->with('success', 'Requirements saved successfully.');
    }

    return redirect()->back()->with('error', 'Failed to save requirements.');
}

}
