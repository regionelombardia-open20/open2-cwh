<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh\models\base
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

namespace open20\amos\cwh\models\base;

use open20\amos\cwh\AmosCwh;
use yii\helpers\ArrayHelper;

/**
 * Class CwhPubblicazioniCwhNodiValidatoriMm
 *
 * This is the base-model class for table "cwh_pubblicazioni_cwh_nodi_validatori_mm".
 *
 * @property integer $id
 * @property integer $cwh_pubblicazioni_id
 * @property integer $cwh_config_id
 * @property integer $cwh_network_id
 * @property string $cwh_nodi_id
 * @property string $created_at
 * @property string $updated_at
 * @property string $deleted_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $deleted_by
 * @property integer $version
 *
 * @property \open20\amos\cwh\models\CwhNodi $cwhNodi
 * @property \open20\amos\cwh\models\CwhPubblicazioni $cwhPubblicazioni
 * @property \open20\amos\cwh\models\CwhConfig $cwhConfig
 *
 * @package open20\amos\cwh\models\base
 */
class CwhPubblicazioniCwhNodiValidatoriMm extends \open20\amos\core\record\Record
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'cwh_pubblicazioni_cwh_nodi_validatori_mm';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['cwh_pubblicazioni_id', 'cwh_nodi_id', 'cwh_config_id', 'cwh_network_id'], 'required'],
            [['created_at', 'updated_at', 'deleted_at'], 'safe'],
            [['created_by', 'updated_by', 'deleted_by', 'cwh_pubblicazioni_id', 'cwh_config_id', 'cwh_network_id'], 'integer'],
            [['cwh_nodi_id'], 'string', 'max' => 255]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return ArrayHelper::merge(parent::attributeLabels(), [
            'cwh_pubblicazioni_id' => AmosCwh::t('amoscwh', 'Cwh Pubblicazioni ID'),
            'cwh_nodi_id' => AmosCwh::t('amoscwh', 'Cwh Nodi ID'),
            'cwh_config_id' => AmosCwh::t('amoscwh', 'Cwh Config ID'),
            'cwh_network_id' => AmosCwh::t('amoscwh', 'Cwh Network ID'),
            'created_at' => AmosCwh::t('amoscwh', 'Creato il'),
            'updated_at' => AmosCwh::t('amoscwh', 'Aggiornato il'),
            'deleted_at' => AmosCwh::t('amoscwh', 'Cancellato il'),
            'created_by' => AmosCwh::t('amoscwh', 'Creato da'),
            'updated_by' => AmosCwh::t('amoscwh', 'Aggiornato da'),
            'deleted_by' => AmosCwh::t('amoscwh', 'Cancellato da'),
            'version' => AmosCwh::t('amoscwh', 'Versione numero'),
        ]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCwhNodi()
    {
        return $this->hasOne(\open20\amos\cwh\models\CwhNodi::className(), ['id' => 'cwh_nodi_id', 'cwh_config_id' => 'cwh_config_id', 'record_id' => 'cwh_network_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCwhPubblicazioni()
    {
        return $this->hasOne(\open20\amos\cwh\models\CwhPubblicazioni::className(), ['id' => 'cwh_pubblicazioni_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCwhConfig()
    {
        return $this->hasOne(\open20\amos\cwh\models\CwhConfig::className(), ['id' => 'cwh_config_id']);
    }
}
