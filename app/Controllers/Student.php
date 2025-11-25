<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\CareerModel;

class Student extends BaseController
{
    // LISTADO DE ESTUDIANTES
    public function index()
    {
        $studentModel = new StudentModel();
        $careerModel  = new CareerModel();

        $students = $studentModel->findAll();
        $careers  = $careerModel->findAll();

        // Mapa id_carrera => nombre para mostrar en la vista
        $careersById = [];
        foreach ($careers as $c) {
            $careersById[$c['id']] = $c['name'];
        }

        $data = [
            'students'    => $students,
            'careersById' => $careersById,
        ];

        return view('students/index', $data);
    }

    // FORMULARIO CREAR ESTUDIANTE
    public function create()
    {
        $careerModel = new CareerModel();
        $data['careers'] = $careerModel->findAll();

        return view('students/create', $data);
    }

    // GUARDAR ESTUDIANTE NUEVO
    public function store()
    {
        $studentModel = new StudentModel();

        $studentModel->insert([
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'career_id'  => $this->request->getPost('career_id'),
        ]);

        return redirect()->to('/students');
    }

    // FORMULARIO EDITAR ESTUDIANTE
    public function edit($id)
    {
        $studentModel = new StudentModel();
        $careerModel  = new CareerModel();

        $data['student'] = $studentModel->find($id);
        $data['careers'] = $careerModel->findAll();

        return view('students/edit', $data);
    }

    // ACTUALIZAR ESTUDIANTE
    public function update($id)
    {
        $studentModel = new StudentModel();

        $studentModel->update($id, [
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'career_id'  => $this->request->getPost('career_id'),
        ]);

        return redirect()->to('/students');
    }

    // ELIMINAR ESTUDIANTE
    public function delete($id)
    {
        $studentModel = new StudentModel();
        $studentModel->delete($id);

        return redirect()->to('/students');
    }
}
