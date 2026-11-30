<?php

namespace App\Controllers;

use App\Models\Core\Api;
use App\Models\CitiesModel;
use App\Models\CountriesModel;
use App\Models\StatesModel;
use Config\Database;


class Locations extends User
{


    public function __construct()
    {
        parent::__construct();

    }

    public function get_countries(){
        $post = $this->request->getPost();
        $CountriesModel = (new CountriesModel());

        $result = $CountriesModel->like('name', $post['searchValue'])->findAll();
        if($result){
            return $this->response->setJSON(['status'=> 200, 'data'=>$result, 'reason'=>'success']);
        }
        exit;
    }

    public function get_country_states(){
        $post = $this->request->getPost();

        $StatesModel = (new StatesModel());

        $result = $StatesModel->like('name', $post['searchValue'])->findAll();

        if($result){
            return $this->response->setJSON(['status'=> 200, 'data'=>$result, 'reason'=>'success']);
        }
        exit;
    }

    public function get_state_cities(){
        $post = $this->request->getPost();
        $CitiesModel = (new CitiesModel());
        $result = $CitiesModel->where('country_id', $post['country_id'])->where('state_id', $post['state_id'])->like('name', $post['searchValue'])->findAll();
        if($result){
            return $this->response->setJSON(['status'=> 200, 'data'=>$result, 'reason'=>'success']);
        }
        exit;
    }

    public function has_country_cities()
    {
        $countryId = $this->request->getPost('country_id');
        if (!is_numeric($countryId) || (int) $countryId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'error' => 'A valid country is required.',
            ]);
        }

        $cityCount = (new CitiesModel())
            ->where('country_id', (int) $countryId)
            ->findAll();
//
//        print_R($cityCount);exit;

        return $this->response->setJSON([
            'has_cities' => $cityCount > 0,
        ]);
    }

    public function get_all_cities() {
        $CitiesModel = new CitiesModel();
        $this->db = $CitiesModel->db;
        // Use parameter binding to prevent SQL injection
        $searchValue = (string) ($this->request->getPost('searchValue') ?? '');
        $search = '%' . $searchValue . '%';

        $sql = 'SELECT cities.*, 
               CONCAT(cities.name, ", ", IFNULL(s.name, ""), ", ", co.name) AS completeAddress, 
               IFNULL(s.name, "") AS state_name, 
               co.name AS country_name 
        FROM cities 
        JOIN countries co ON cities.country_id = co.id 
        LEFT JOIN states s ON cities.state_id = s.id 
        WHERE cities.name LIKE ?';
        $params = [$search];

        $countryId = $this->request->getPost('country_id');
        if (is_numeric($countryId) && (int) $countryId > 0) {
            $sql .= ' AND cities.country_id = ?';
            $params[] = (int) $countryId;
        }

        $stateId = $this->request->getPost('state_id');
        if (is_numeric($stateId) && (int) $stateId > 0) {
            $sql .= ' AND cities.state_id = ?';
            $params[] = (int) $stateId;
        }

        $sql .= ' ORDER BY CASE WHEN cities.name LIKE ? THEN 1 ELSE 2 END, cities.name ASC';
        $params[] = $search;
        $query = $this->db->query($sql, $params);
        $result = $query->getResult();

//        print_R($result);exit;
        if ($result) {
            return $this->response->setJSON(['status' => 200, 'data' => $result, 'reason' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 404, 'data' => [], 'reason' => 'No data found']);
        }
    }

}