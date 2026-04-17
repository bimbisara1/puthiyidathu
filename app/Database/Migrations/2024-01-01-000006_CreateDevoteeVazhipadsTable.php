<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateDevoteeVazhipadsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'devotee_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false,
            ],
            'vazhipad_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => false,
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('devotee_id');
        $this->forge->addKey('vazhipad_id');
        $this->forge->addUniqueKey(['devotee_id', 'vazhipad_id']);
        $this->forge->addForeignKey('devotee_id', 'devotees', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('vazhipad_id', 'vazhipads', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('devotee_vazhipads', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('devotee_vazhipads', true);
    }
}
