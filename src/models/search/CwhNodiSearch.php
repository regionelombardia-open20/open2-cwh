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

namespace open20\amos\cwh\models\search;

use open20\amos\core\record\Record;
use open20\amos\cwh\models\base\CwhAuthAssignment;
use open20\amos\cwh\models\CwhNodi;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * CwhNodiSearch represents the model behind the search form about `open20\amos\cwh\models\CwhNodi`.
 */
class CwhNodiSearch extends CwhNodi
{

    /**
     *
     * @param Record $model
     * @param bool $return_query
     * @return Record|Array
     */
    public static function findByModel(Record $model, $return_query = false)
    {
        $permissionPrefix = Yii::$app->getModule('cwh')->permissionPrefix;

        $permission = [
            $permissionPrefix.'_CREATE_'.get_class($model),
            $permissionPrefix.'_VALIDATE_'.get_class($model)
        ];

        $query = CwhNodi::find()
            ->leftJoin(CwhAuthAssignment::tableName(),
                CwhAuthAssignment::tableName().'.cwh_nodi_id = '.self::tableName().'.id')
            ->andWhere([
            CwhAuthAssignment::tableName().'.item_name' => $permission,
            CwhAuthAssignment::tableName().'.user_id' => Yii::$app->getUser()->id
        ]);

        if ($return_query) {
            return $query;
        }
        return $query->all();
    }

    public function rules()
    {
        return [
            [['id', 'classname'], 'safe'],
            [['cwh_config_id', 'record_id'], 'integer'],
        ];
    }

    public function scenarios()
    {
// bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = CwhNodi::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'cwh_config_id' => $this->cwh_config_id,
            'record_id' => $this->record_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'classname', $this->classname]);

        return $dataProvider;
    }
}