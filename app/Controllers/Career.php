<?php

namespace App\Controllers;

use App\Models\CareerModel;

class Career extends BaseController
{
    // LISTADO DE CARRERAS
    public function index()
    {
        $careerModel = new CareerModel();
        $data['careers'] = $careerModel->findAll();

        return view('careers/index', $data);
    }

    // FORMULARIO CREAR CARRERA
    public function create()
    {
        return view('careers/create');
    }

    // GUARDAR CARRERA NUEVA
    public function store()
    {
        $careerModel = new CareerModel();

        $careerModel->insert([
            'name' => $this->request->getPost('name'),
        ]);

        // redirect simple, siempre dentro del mismo dominio
        return redirect()->to('/careers');
    }

    // FORMULARIO EDITAR CARRERA
    public function edit($id)
    {
        $careerModel = new CareerModel();
        $data['career'] = $careerModel->find($id);

        return view('careers/edit', $data);
    }

    // ACTUALIZAR CARRERA
    public function update($id)
    {
        $careerModel = new CareerModel();

        $careerModel->update($id, [
            'name' => $this->request->getPost('name'),
        ]);

        return redirect()->to('/careers');
    }

    // ELIMINAR CARRERA
    public function delete($id)
    {
        $careerModel = new CareerModel();
        $careerModel->delete($id);

        return redirect()->to('/careers');
    }
}
