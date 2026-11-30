<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class AddressesController extends BaseController
{
    private $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ((int) session('is_super_admin') !== 1) {
            return redirect()->to(base_url('admin/login'));
        }

        return view('admin/common/header', ['title' => 'Addresses'])
            . view('admin/addresses')
            . view('admin/common/footer');
    }

    public function suggestions()
    {
        if ((int) session('is_super_admin') !== 1) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        $type = $this->request->getGet('type');
        $term = trim((string) $this->request->getGet('term'));
        if (!in_array($type, ['country', 'state', 'city'], true) || strlen($term) < 2) {
            return $this->response->setJSON([]);
        }

        $countryName = trim((string) $this->request->getGet('country'));
        $stateName = trim((string) $this->request->getGet('state'));
        $cityName = trim((string) $this->request->getGet('city'));
        $likeTerm = '%' . $term . '%';

        if ($type === 'country') {
            $sql = 'SELECT countries.name FROM countries WHERE countries.name LIKE ?';
            $values = [$likeTerm];

            if ($stateName !== '' || $cityName !== '') {
                $sql .= ' AND EXISTS (
                    SELECT 1 FROM cities
                    LEFT JOIN states ON states.id = cities.state_id
                    WHERE cities.country_id = countries.id';
                if ($stateName !== '') {
                    $sql .= ' AND LOWER(TRIM(states.name)) = ?';
                    $values[] = strtolower($stateName);
                }
                if ($cityName !== '') {
                    $sql .= ' AND LOWER(TRIM(cities.name)) = ?';
                    $values[] = strtolower($cityName);
                }
                $sql .= ')';
            }
        } elseif ($type === 'state') {
            if ($countryName === '') {
                return $this->response->setJSON([]);
            }
            $country = $this->findByName('countries', $countryName);
            if (!$country) {
                return $this->response->setJSON([]);
            }

            if ($this->db->fieldExists('country_id', 'states')) {
                $sql = 'SELECT states.name FROM states WHERE states.name LIKE ? AND states.country_id = ?';
                $values = [$likeTerm, $country['id']];
            } else {
                $sql = 'SELECT states.name FROM states WHERE states.name LIKE ? AND EXISTS (
                    SELECT 1 FROM cities
                    WHERE cities.state_id = states.id AND cities.country_id = ?
                )';
                $values = [$likeTerm, $country['id']];
            }
            if ($cityName !== '') {
                $sql .= ' AND EXISTS (
                    SELECT 1 FROM cities
                    WHERE cities.state_id = states.id
                      AND cities.country_id = ?
                      AND LOWER(TRIM(cities.name)) = ?
                )';
                $values[] = $country['id'];
                $values[] = strtolower($cityName);
            }
        } else {
            if ($countryName === '') {
                return $this->response->setJSON([]);
            }
            $country = $this->findByName('countries', $countryName);
            if (!$country) {
                return $this->response->setJSON([]);
            }

            $sql = 'SELECT cities.name FROM cities WHERE cities.name LIKE ? AND cities.country_id = ?';
            $values = [$likeTerm, $country['id']];
            if ($stateName !== '') {
                $sql .= ' AND EXISTS (
                    SELECT 1 FROM states
                    WHERE states.id = cities.state_id
                      AND states.country_id = ?
                      AND LOWER(TRIM(states.name)) = ?
                )';
                $stateValues = [$country['id'], strtolower($stateName)];
                if (!$this->db->fieldExists('country_id', 'states')) {
                    $sql = 'SELECT cities.name FROM cities
                        INNER JOIN states ON states.id = cities.state_id
                        WHERE cities.name LIKE ? AND cities.country_id = ?
                          AND LOWER(TRIM(states.name)) = ?';
                    $stateValues = [strtolower($stateName)];
                }
                $values = array_merge($values, $stateValues);
            }
        }

        $rows = $this->db->query($sql . ' ORDER BY name ASC LIMIT 10', $values)->getResultArray();
        return $this->response->setJSON(array_column($rows, 'name'));
    }

    public function save()
    {
        if ((int) session('is_super_admin') !== 1) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }

        $countryName = trim((string) $this->request->getPost('country'));
        $stateName = trim((string) $this->request->getPost('state'));
        $cityName = trim((string) $this->request->getPost('city'));

        if ($countryName === '' || $cityName === '') {
            return redirect()->to(base_url('admin/addresses'))
                ->withInput()
                ->with('error', 'Country and city are required.');
        }

        try {
            $this->db->transBegin();

            $country = $this->findOrCreate('countries', $countryName);
            $state = null;
            if ($stateName !== '') {
                $stateData = [];
                if ($this->db->fieldExists('country_id', 'states')) {
                    $stateData['country_id'] = $country['id'];
                }
                $state = $this->findOrCreate('states', $stateName, $stateData);
            }

            $cityData = [
                'country_id' => $country['id'],
                'state_id' => $state ? $state['id'] : null,
            ];
            $this->findOrCreate('cities', $cityName, $cityData);

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('The address could not be saved.');
            }
            $this->db->transCommit();

            return redirect()->to(base_url('admin/addresses'))
                ->with('success', 'Address saved. Existing country, state, and city records were reused where available.');
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Unable to save admin address: ' . $e->getMessage());

            return redirect()->to(base_url('admin/addresses'))
                ->withInput()
                ->with('error', 'The address could not be saved. Please try again or contact support.');
        }
    }

    private function findByName(string $table, string $name, array $conditions = []): ?array
    {
        $sql = 'SELECT id FROM ' . $table . ' WHERE LOWER(TRIM(name)) = ?';
        $values = [strtolower(trim($name))];

        foreach ($conditions as $column => $value) {
            if ($value === null) {
                $sql .= ' AND ' . $column . ' IS NULL';
            } else {
                $sql .= ' AND ' . $column . ' = ?';
                $values[] = $value;
            }
        }

        return $this->db->query($sql . ' LIMIT 1', $values)->getRowArray() ?: null;
    }

    private function findOrCreate(string $table, string $name, array $conditions = []): array
    {
        $existing = $this->findByName($table, $name, $conditions);
        if ($existing) {
            return $existing;
        }

        $this->db->table($table)->insert(array_merge(['name' => $name], $conditions));
        return ['id' => $this->db->insertID()];
    }
}
