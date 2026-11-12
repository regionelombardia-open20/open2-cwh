<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh\migrations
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

use open20\amos\cwh\models\CwhConfig;
use open20\amos\cwh\models\CwhConfigContents;
use open20\amos\cwh\models\CwhPubblicazioni;
use open20\amos\cwh\models\CwhPubblicazioniCwhNodiEditoriMm;
use open20\amos\cwh\models\CwhPubblicazioniCwhNodiValidatoriMm;
use yii\db\Migration;
use yii\db\Query;

/**
 * Class m180326_131609_alter_cwh_regole_pubblicazione
 */
class m180326_131609_update_cwh_regole_pubblicazione extends Migration
{

    public function up()
    {
        try {

            $this->update('cwh_regole_pubblicazione', ['nome' => 'Solo gli utenti per aree di interesse'], ['id' => 2]);

            return true;

        } catch (\yii\base\Exception $ex) {
            echo $ex->getMessage();
            return false;
        }
    }

    public function down()
    {
        try {
            $this->update('cwh_regole_pubblicazione', ['nome' => 'Tutti gli utenti con specifici "tag aree di interesse"'], ['id' => 2]);

            return true;

        } catch (\yii\base\Exception $ex) {
            echo $ex->getMessage();
            return false;
        }

    }

}

