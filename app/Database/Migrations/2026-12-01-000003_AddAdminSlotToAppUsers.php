<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminSlotToAppUsers extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE `app_users` ADD COLUMN `admin_slot` TINYINT UNSIGNED NULL DEFAULT NULL, ADD UNIQUE KEY `uq_app_users_admin_slot` (`admin_slot`)');
        $this->db->query("UPDATE `app_users` SET `admin_slot` = 1 WHERE `role` = 'super_admin' ORDER BY `id` ASC LIMIT 1");
    }

    public function down()
    {
        // Do not remove the unique marker or alter shared user/account data automatically.
    }
}
