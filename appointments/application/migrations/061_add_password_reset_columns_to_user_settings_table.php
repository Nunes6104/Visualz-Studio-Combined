<?php defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_password_reset_columns_to_user_settings_table extends EA_Migration
{
    public function up(): void
    {
        if (!$this->db->field_exists('password_reset_token', 'user_settings')) {
            $this->dbforge->add_column('user_settings', [
                'password_reset_token' => [
                    'type' => 'VARCHAR',
                    'constraint' => 64,
                    'null' => true,
                    'after' => 'password',
                ],
            ]);
        }

        if (!$this->db->field_exists('password_reset_expires', 'user_settings')) {
            $this->dbforge->add_column('user_settings', [
                'password_reset_expires' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'password_reset_token',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->field_exists('password_reset_token', 'user_settings')) {
            $this->dbforge->drop_column('user_settings', 'password_reset_token');
        }

        if ($this->db->field_exists('password_reset_expires', 'user_settings')) {
            $this->dbforge->drop_column('user_settings', 'password_reset_expires');
        }
    }
}