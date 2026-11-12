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

namespace open20\amos\cwh\models;

use open20\amos\cwh\models\base\CwhNodiView;
use yii\base\Exception;

/**
 * This is the model class for table "cwh_nodi".
 */
class CwhNodi extends \open20\amos\cwh\models\base\CwhNodi
{
    private $text;

    /*
      public static function find()
      {
      return new \open20\amos\cwh\models\query\CwhNodiQuery(get_called_class());
      }
     */

    public static function primaryKey()
    {
        return [
            'id'
        ];
    }

    /**
     * @return mixed
     */
    public function getText()
    {

        if (!$this->text) {
            if (isset($this->record_id)) {
                $NodeRecordClass = $this->classname;
                $model = $NodeRecordClass::findOne($this->record_id);
                if (!(is_null($model))) {
                    $this->text = $model->__toString();
                }
            }
        }

        return $this->text;
    }

    /**
     * @param mixed $text
     */
    public function setText($text)
    {
        $this->text = $text;
    }

    /**
     *
     */
    public static function mustReset()
    {

        try {
            $maxdate = CwhNodi::find()->max('updated_at');
            $maxdate_view = CwhNodiView::find()->max('updated_at');
            if ($maxdate != $maxdate_view) {
                CwhNodi::deleteAll();
                \Yii::$app->db->createCommand('INSERT ' . CwhNodi::tableName() . ' SELECT * FROM ' . CwhNodiView::tablename())->execute();
            }
        } catch (Exception $ex) {
            \Yii::getLogger()->log($ex->getTraceAsString(), \yii\log\Logger::LEVEL_ERROR);
        }
    }

}
