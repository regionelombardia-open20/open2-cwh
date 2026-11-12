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

class m150803_000009_permissions_cwh extends \yii\db\Migration
{

    const TABLE_PERMISSION = '{{%auth_item}}';

    public function safeUp()
    {
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHREGOLEPUBBLICAZIONE_CREATE',
            'type' => '2',
            'description' => 'Permesso di CREATE sul model CwhRegolePubblicazione'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHREGOLEPUBBLICAZIONE_DELETE',
            'type' => '2',
            'description' => 'Permesso di DELETE sul model CwhRegolePubblicazione'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHREGOLEPUBBLICAZIONE_READ',
            'type' => '2',
            'description' => 'Permesso di READ sul model CwhRegolePubblicazione'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHREGOLEPUBBLICAZIONE_UPDATE',
            'type' => '2',
            'description' => 'Permesso di UPDATE sul model CwhRegolePubblicazione'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHCONFIG_CREATE',
            'type' => '2',
            'description' => 'Permesso di CREATE sul model CwhConfig'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHCONFIG_DELETE',
            'type' => '2',
            'description' => 'Permesso di DELETE sul model CwhConfig'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHCONFIG_READ',
            'type' => '2',
            'description' => 'Permesso di READ sul model CwhConfig'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHCONFIG_UPDATE',
            'type' => '2',
            'description' => 'Permesso di UPDATE sul model CwhConfig'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHNODI_CREATE',
            'type' => '2',
            'description' => 'Permesso di CREATE sul model CwhNodi'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHNODI_DELETE',
            'type' => '2',
            'description' => 'Permesso di DELETE sul model CwhNodi'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHNODI_READ',
            'type' => '2',
            'description' => 'Permesso di READ sul model CwhNodi'
        ]);
        $this->insert(self::TABLE_PERMISSION, [
            'name' => 'CWHNODI_UPDATE',
            'type' => '2',
            'description' => 'Permesso di UPDATE sul model CwhNodi'
        ]);
    }

    public function safeDown()
    {
        echo "Down() non previsto per il file m150803_000009_permissions_cwh";
        return true;
    }

}