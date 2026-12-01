<?php

namespace App\Controllers;

use App\Models\CitiesModel;
use App\Models\InstitutionModel;

class Institution extends User
{
    public function __construct()
    {
        parent::__construct();

    }

    public function add_new()
    {
        $required_data = [
            'institution_name' => 'Institution name is required',
            'institution_country_id' => 'Institution country is required',
        ];

        $post = $this->request->getPost();
        $post['institution_state_id'] = ($post['institution_state_id'] ?? '') ?: null;
        $post['institution_city_id'] = ($post['institution_city_id'] ?? '') ?: null;

        // Validate required fields
        foreach ($required_data as $field => $message) {
            if (!isset($post[$field]) || $post[$field] === '') {
                return $this->response->setStatusCode(400)->setJSON([
                    'error' => "{$message} is required"
                ]);
            }
        }

        $hasCities = (new CitiesModel())
            ->where('country_id', $post['institution_country_id'])
            ->countAllResults() > 0;

        if ($hasCities && $post['institution_city_id'] === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'error' => 'Institution city is required'
            ]);
        }

        // Check if institution already exists
        $existingInstitution = $this->checkExistInstitution($post);

        if (empty($existingInstitution)) {
            $result = (new InstitutionModel())->insert([
                'name'       => $post['institution_name'],
                'country_id' => $post['institution_country_id'],
                'state_id'   => $post['institution_state_id'],
                'city_id'    => $post['institution_city_id'],
                'date_time'  => date('Y-m-d H:i:s'),
            ]);

            if ($result) { // $result holds the inserted ID
                return $this->response->setStatusCode(200)->setJSON([
                    'institution_name' => $post['institution_name'],
                    'institution_id'   => $result
                ]);
            } else {
                return $this->response->setStatusCode(500)->setJSON([
                    'error' => 'Problem inserting to database'
                ]);
            }
        }

        return $this->response->setStatusCode(409)->setJSON([
            'error' => 'Institution already exists'
        ]);
    }


    private function checkExistInstitution($post) {
        $query = (new InstitutionModel())
            ->select('*')
            ->where('name', $post['institution_name'])
            ->where('country_id', $post['institution_country_id']);

        $query->where('state_id', $post['institution_state_id']);
        $query->where('city_id', $post['institution_city_id']);

        return $query->findAll();
    }



}
