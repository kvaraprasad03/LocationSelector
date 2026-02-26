<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/** @property Location_model $Location_model
 *  @property CI_input $input
 *  @property Load $load
 * */ 


class LocationController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Location_model');
    }

    public function index() {
        $data['countries'] = $this->Location_model->getCountries();
        $this->load->view('location_view', $data);
    }

    public function getStates() {
        echo json_encode(
            $this->Location_model->getStates(
                $this->input->post('country_id')
            )
        );
    }

    public function getCities() {
        echo json_encode(
            $this->Location_model->getCities(
                $this->input->post('state_id')
            )
        );
    }

    public function addState() {
        $state = trim($this->input->post('state'));
        $country_id = $this->input->post('country_id');

        if ($this->Location_model->stateExists($state, $country_id)) {
            echo json_encode(['status' => 'exists']);
            return;
        }

        $this->Location_model->insertState([
            'state' => $state,
            'state_code' => '',
            'active' => 1,
            'country_id' => $country_id
        ]);

        echo json_encode(['status' => 'success']);
    }

    public function addCity() {
        $city = trim($this->input->post('city'));
        $state_id = $this->input->post('state_id');

        if ($this->Location_model->cityExists($city, $state_id)) {
            echo json_encode(['status' => 'exists']);
            return;
        }

        $this->Location_model->insertCity([
            'city' => $city,
            'state_id' => $state_id
        ]);

        echo json_encode(['status' => 'success']);
    }
}