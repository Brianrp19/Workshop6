<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCareerIdToStudents extends Migration
{
    public function up()
    {
        $fields = [
            'career_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'after'      => 'email', // solo orden visual
            ],
        ];

        $this->forge->addColumn('students', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('students', 'career_id');
    }
}
