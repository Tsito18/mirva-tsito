<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Insription extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('InsriptionModel');
    }

    public function index()
    {
        $data = $this->InsriptionModel->findAll();
        echo json_encode($data);
    }

    public function store()
    {
        $is_passed = $this->input->post("");
        $date_inscription = $this->input->post("");
        $classe_id_classe  = $this->input->post("");
        $annee_scolaire_id_annee_scolaire   = $this->input->post("");
        $eleve_id_eleve    = $this->input->post("");
        $image    = $this->input->post("");
        $is_droit_payed    = $this->input->post("");

        $data = [
            "is_passed" => $is_passed,
            "date_inscription" => $date_inscription,
            "classe_id_classe" => $classe_id_classe,
            "annee_scolaire_id_annee_scolaire" => $annee_scolaire_id_annee_scolaire,
            "eleve_id_eleve" => $eleve_id_eleve,
            "image" => $image,
            "is_droit_payed" => $is_droit_payed,
        ];

        $this->InsriptionModel->insert($data);
        echo json_encode(['status' => 'success']);
    }

    public function update($id)
    {
        $is_passed = $this->input->post("");
        $date_inscription = $this->input->post("");
        $classe_id_classe  = $this->input->post("");
        $annee_scolaire_id_annee_scolaire   = $this->input->post("");
        $eleve_id_eleve = $this->input->post("");
        $image = $this->input->post("");
        $is_droit_payed = $this->input->post("");

        $data = [
            "is_passed" => $is_passed,
            "date_inscription" => $date_inscription,
            "classe_id_classe" => $classe_id_classe,
            "annee_scolaire_id_annee_scolaire" => $annee_scolaire_id_annee_scolaire,
            "eleve_id_eleve" => $eleve_id_eleve,
            "image" => $image,
            "is_droit_payed" => $is_droit_payed,
        ];

        $this->InsriptionModel->update($id, $data);
        echo json_encode(value: ['status' => 'updated']);
    }

    public function delete($id)
    {
        $this->InsriptionModel->delete($id);
        echo json_encode(['status' => 'deleted']);
    }
}
