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

/**
 * Class m170414_091141_update_cwh_pubblicazioni
 */
class m170414_091141_update_cwh_pubblicazioni extends Migration
{
    const TABLE = '{{%cwh_regole_pubblicazione}}';

    public function safeUp()
    {
        $this->update(
            self::TABLE,
            [
                'nome' => 'Tutti gli utenti',
            ],
            [
                'id' => 1
            ]
        );
        $this->update(
            self::TABLE,
            [
                'nome' => 'Tutti gli utenti con specifici "tag aree di interesse"',
            ],
            [
                'id' => 2
            ]
        );
        $this->update(
            self::TABLE,
            [
                'nome' => 'Tutti gli utenti in determinati ambiti',
            ],
            [
                'id' => 3
            ]
        );
        $this->update(
            self::TABLE,
            [
                'nome' => 'Tutti gli utenti in determinati ambiti e con specifici "tag aree di interesse"',
            ],
            [
                'id' => 4
            ]
        );
    }

    public function safeDown()
    {
        echo "Down() non previsto per il file m170414_091141_update_cwh_pubblicazioni";
        return true;
    }
}
