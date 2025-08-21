<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employer extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('EmployerModel');
    }

    public function index()
    {
        $data = $this->EmployerModel->findAll();
        echo json_encode($data);
    }

    public function store()
    {
        $photo = $_FILES["photo"];
        $cv = $_FILES["cv"];
        $nom = $this->input->post("nom");
        $date = $this->input->post("date");
        $nationalite = $this->input->post("nationalite");
        $emailP = $this->input->post("emailP");
        $prenom = $this->input->post("prenom");
        $cin = $this->input->post("cin");
        $genre = $this->input->post("genre");
        $telephone = $this->input->post("telephone");
        $adress = $this->input->post("adress");
        $poste = $this->input->post("poste");
        $dateEmbauche = $this->input->post("dateEmbauche");
        $salaire = $this->input->post("salaire");
        $contrat = $this->input->post("contrat");
        $emailPro = $this->input->post("emailPro");
        $niveau = $this->input->post("niveau");
        $specialisation = $this->input->post("specialisation");
        $certification = $this->input->post("certification");
        $nomContact = $this->input->post("nomContact");
        $relation = $this->input->post("relation");
        $tel = $this->input->post("tel");
        $email = $this->input->post("email");

        if ($nom == "" || $genre == "" || $poste == "" || $contrat == "" || $niveau == "") {
            echo json_encode([
                "vide" => true
            ]);
        } else {

            $this->EmployerModel->insert([
                "nom" => $nom,
                "date_naissance" => $date,
                "nationalite" => $nationalite,
                "email_perso" => $emailP,
                "prenom" => $prenom,
                "cin" => $cin,
                "genre" => $genre,
                "telephone" => $telephone,
                "adresse" => $adress,
                "poste" => $poste,
                "date_embauche" => $dateEmbauche,
                "salaire_mensuel" => $salaire,
                "contrat" => $contrat,
                "email_professionel" => $emailPro,
                "niveau_etude" => $niveau,
                "specialisation" => $specialisation,
                "certification" => $certification,
                "nom_contact" => $nomContact,
                "relation" => $relation,
                "teletphone_contact" => $tel,
                "email_contact" => $email,
                "img" => ($photo["name"] == "") ? "Public/img/avatar.jpg" : "Public/uploads/imgs/" . $photo["name"],
                "cv" => "Public/uploads/docs/" . $cv["name"],
            ]);

            move_uploaded_file($photo["tmp_name"], "Public/uploads/imgs/" . $photo["name"]);
            move_uploaded_file($cv["tmp_name"], "Public/uploads/docs/" . $cv["name"]);

            echo json_encode([
                "vide" => false,
                'status' => 'success'
            ]);
        }
    }

    // public function store()
    // {
    //     $input = $this->input->post();
    //     $this->EmployerModel->insert($input);
    //     echo json_encode(['status' => 'success']);
    // }

    public function update($id)
    {
        $photo = $_FILES["photo"];
        $cv = $_FILES["cv"];

        $nom = $this->input->post("nom");
        $date = $this->input->post("dateNaissance");
        $nationalite = $this->input->post("nationalite");
        $emailP = $this->input->post("emailPerso");
        $prenom = $this->input->post("prenom");
        $cin = $this->input->post("cin");
        $genre = $this->input->post("genre");
        $telephone = $this->input->post("telPerso");
        $adress = $this->input->post("adress");
        $poste = $this->input->post("poste");
        $dateEmbauche = $this->input->post("dateEmbauche");
        $salaire = $this->input->post("salaireMensuel");
        $contrat = $this->input->post("contrat");
        $emailPro = $this->input->post("emailProfess");
        $niveau = $this->input->post("niveau");
        $specialisation = $this->input->post("specification");
        $certification = $this->input->post("certification");
        $nomContact = $this->input->post("nomContact");
        $relation = $this->input->post("relation");
        $tel = $this->input->post("telContact");
        $email = $this->input->post("emailContact");

        if ($nom == "" || $genre == "" || $poste == "" || $contrat == "" || $niveau == "") {
            echo json_encode([
                "vide" => true
            ]);
        } else {

            if ($photo["size"] > 0 && $cv["size"] == 0) {
                $this->EmployerModel->update($id, [
                    "nom" => $nom,
                    "date_naissance" => $date,
                    "nationalite" => $nationalite,
                    "email_perso" => $emailP,
                    "prenom" => $prenom,
                    "cin" => $cin,
                    "genre" => $genre,
                    "telephone" => $telephone,
                    "adresse" => $adress,
                    "poste" => $poste,
                    "date_embauche" => $dateEmbauche,
                    "salaire_mensuel" => $salaire,
                    "contrat" => $contrat,
                    "email_professionel" => $emailPro,
                    "niveau_etude" => $niveau,
                    "specialisation" => $specialisation,
                    "certification" => $certification,
                    "nom_contact" => $nomContact,
                    "relation" => $relation,
                    "teletphone_contact" => $tel,
                    "email_contact" => $email,
                    "img" => "Public/uploads/imgs/" . $photo["name"],
                ]);
                move_uploaded_file($photo["tmp_name"], "Public/uploads/imgs/" . $photo["name"]);
            } elseif ($photo["size"] == 0 && $cv["size"] > 0) {
                $this->EmployerModel->update($id, [
                    "nom" => $nom,
                    "date_naissance" => $date,
                    "nationalite" => $nationalite,
                    "email_perso" => $emailP,
                    "prenom" => $prenom,
                    "cin" => $cin,
                    "genre" => $genre,
                    "telephone" => $telephone,
                    "adresse" => $adress,
                    "poste" => $poste,
                    "date_embauche" => $dateEmbauche,
                    "salaire_mensuel" => $salaire,
                    "contrat" => $contrat,
                    "email_professionel" => $emailPro,
                    "niveau_etude" => $niveau,
                    "specialisation" => $specialisation,
                    "certification" => $certification,
                    "nom_contact" => $nomContact,
                    "relation" => $relation,
                    "teletphone_contact" => $tel,
                    "email_contact" => $email,
                    "cv" => "Public/uploads/docs/" . $cv["name"],
                ]);
                move_uploaded_file($cv["tmp_name"], "Public/uploads/docs/" . $cv["name"]);
            } elseif ($photo["size"] == 0 && $cv["size"] == 0) {
                $this->EmployerModel->update($id, [
                    "nom" => $nom,
                    "date_naissance" => $date,
                    "nationalite" => $nationalite,
                    "email_perso" => $emailP,
                    "prenom" => $prenom,
                    "cin" => $cin,
                    "genre" => $genre,
                    "telephone" => $telephone,
                    "adresse" => $adress,
                    "poste" => $poste,
                    "date_embauche" => $dateEmbauche,
                    "salaire_mensuel" => $salaire,
                    "contrat" => $contrat,
                    "email_professionel" => $emailPro,
                    "niveau_etude" => $niveau,
                    "specialisation" => $specialisation,
                    "certification" => $certification,
                    "nom_contact" => $nomContact,
                    "relation" => $relation,
                    "teletphone_contact" => $tel,
                    "email_contact" => $email
                ]);
            } else {
                $this->EmployerModel->update($id, [
                    "nom" => $nom,
                    "date_naissance" => $date,
                    "nationalite" => $nationalite,
                    "email_perso" => $emailP,
                    "prenom" => $prenom,
                    "cin" => $cin,
                    "genre" => $genre,
                    "telephone" => $telephone,
                    "adresse" => $adress,
                    "poste" => $poste,
                    "date_embauche" => $dateEmbauche,
                    "salaire_mensuel" => $salaire,
                    "contrat" => $contrat,
                    "email_professionel" => $emailPro,
                    "niveau_etude" => $niveau,
                    "specialisation" => $specialisation,
                    "certification" => $certification,
                    "nom_contact" => $nomContact,
                    "relation" => $relation,
                    "teletphone_contact" => $tel,
                    "email_contact" => $email,
                    "img" => ($photo["name"] == "") ? "Public/img/avatar.jpg" : "Public/uploads/imgs/" . $photo["name"],
                    "cv" => "Public/uploads/docs/" . $cv["name"],
                ]);

                move_uploaded_file($photo["tmp_name"], "Public/uploads/imgs/" . $photo["name"]);
                move_uploaded_file($cv["tmp_name"], "Public/uploads/docs/" . $cv["name"]);
            }

            echo json_encode([
                "vide" => false,
                'status' => 'updated'
            ]);
        }
    }

    // public function update($id)
    // {
    //     $data = $this->input->post();
    //     $this->EmployerModel->update($id, $data);
    //     echo json_encode(['status' => 'updated']);
    // }

    public function delete($id)
    {
        $this->EmployerModel->delete($id);
        echo json_encode(['status' => 'deleted']);
    }
}