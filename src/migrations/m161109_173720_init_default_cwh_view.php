<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh
 * @author    Aria S.p.A. <protocollo@pec.ariaspa.it>
 * @license   GNU General Public License v3.0 <https://www.gnu.org/licenses/gpl-3.0.html>
 * @link      https://www.ariaspa.it/
 *
 * This file is part of OPEN 2.0.
 *
 * OPEN 2.0 is free software: you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * OPEN 2.0 is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with OPEN 2.0. If not, see <https://www.gnu.org/licenses/>.
 */

use yii\db\Migration;
use yii\db\Schema;

class m161109_173720_init_default_cwh_view extends Migration
{


    public function safeUp()
    {
        $this->execute("
        CREATE OR REPLACE VIEW `cwh_nodi_view`  AS  
      
        select concat('user-',`user`.`id`) AS `id`,2 AS `cwh_config_id`,
        `user`.`id` AS `record_id`,'common\\\\models\\\\User' AS `classname`,
        `user`.`created_at` AS `created_at`,`user`.`updated_at` AS `updated_at`,`user`.`deleted_at` AS `deleted_at`,`user`.`created_by` AS `created_by`,`user`.`updated_by` AS `updated_by`,`user`.`deleted_by` AS `deleted_by` 
        from (`user` join `user_profile` on((`user`.`id` = `user_profile`.`user_id`))) 
        ;");

        return true;
    }

    public function safeDown()
    {

        return true;
    }
}
