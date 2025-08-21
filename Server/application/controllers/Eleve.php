<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Eleve extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('EleveModel');
    }

    public function index()
    {
        $data = $this->EleveModel->findAll();
        echo json_encode($data);
    }

    public function store()
    {
        $nom = $this->input->post("");
        $prenom = $this->input->post("");
        $adresse = $this->input->post("");
        $telephone = $this->input->post("");
        $parent_id_parent  = $this->input->post("");
        $date_naissance  = $this->input->post("");
        $sexe  = $this->input->post("");
        $maladie  = $this->input->post("");
        $photo  = $_FILES[""];

        // PARENT
        $nom_pere = $this->input->post("");
        $nom_mere = $this->input->post("");
        $profession_pere = $this->input->post("");
        $profession_mere = $this->input->post("");
        $telephone_pere = $this->input->post("");
        $telephone_mere = $this->input->post("");
        $adresse_parent = $this->input->post("");
        $pc_cin_pere = $this->input->post("");
        $pc_cin_mere = $this->input->post("");
        $type = $this->input->post("");

        $data = [
            "nom" => $nom,
            "prenom" => $prenom,
            "adresse" => $adresse,
            "telephone" => $telephone,
            "parent_id_parent" => $parent_id_parent,
            "date_naissance" => $date_naissance,
            "sexe" => $sexe,
            "maladie" => $maladie,
            "photo" => $photo,
        ];

        // data PARENT
        $dataParent = [
            "nom_pere" => $nom_pere,
            "nom_mere" => $nom_mere,
            "profession_pere" => $profession_pere,
            "profession_mere" => $profession_mere,
            "telephone_pere" => $telephone_pere,
            "telephone_mere" => $telephone_mere,
            "adresse_parent" => $adresse_parent,
            "pc_cin_pere" => $pc_cin_pere,
            "pc_cin_mere" => $pc_cin_mere,
            "type" => $type,
        ];

        $this->EleveModel->insert($data);
        $this->EleveModel->insertParent($dataParent);

        echo json_encode(['status' => 'success']);
    }

    public function update($id, $idParent)
    {
        $nom = $this->input->post("");
        $prenom = $this->input->post("");
        $adresse = $this->input->post("");
        $telephone = $this->input->post("");
        $parent_id_parent  = $this->input->post("");
        $date_naissance  = $this->input->post("");
        $sexe  = $this->input->post("");
        $maladie  = $this->input->post("");
        $photo  = $_FILES[""];


        // PARENT
        $nom_pere = $this->input->post("");
        $nom_mere = $this->input->post("");
        $profession_pere = $this->input->post("");
        $profession_mere = $this->input->post("");
        $telephone_pere = $this->input->post("");
        $telephone_mere = $this->input->post("");
        $adresse_parent = $this->input->post("");
        $pc_cin_pere = $this->input->post("");
        $pc_cin_mere = $this->input->post("");
        $type = $this->input->post("");


        $data = [
            "nom" => $nom,
            "prenom" => $prenom,
            "adresse" => $adresse,
            "telephone" => $telephone,
            "parent_id_parent" => $parent_id_parent,
            "date_naissance" => $date_naissance,
            "sexe" => $sexe,
            "maladie" => $maladie,
            "photo" => $photo,
        ];

        // data PARENT
        $dataParent = [
            "nom_pere" => $nom_pere,
            "nom_mere" => $nom_mere,
            "profession_pere" => $profession_pere,
            "profession_mere" => $profession_mere,
            "telephone_pere" => $telephone_pere,
            "telephone_mere" => $telephone_mere,
            "adresse_parent" => $adresse_parent,
            "pc_cin_pere" => $pc_cin_pere,
            "pc_cin_mere" => $pc_cin_mere,
            "type" => $type,
        ];


        $this->EleveModel->update($id, $data);
        $this->EleveModel->updateParent($idParent, $dataParent);
        
        echo json_encode(['status' => 'updated']);
    }

    public function delete($id)
    {
        $this->EleveModel->delete($id);
        echo json_encode(['status' => 'deleted']);
    }
}
