<?php
/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos-cwh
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

use open20\amos\cwh\AmosCwh;

/**
 *
 * @var $this \yii\web\View
 * @var $Content \open20\amos\cwh\models\CwhConfigContents
 */

$this->title = AmosCwh::t('wizard', 'Configurazione {contents} del progetto {appName}', [
    'appName' => Yii::$app->name,
    'contents' => $Content->label
]);

\open20\amos\layout\assets\SpinnerWaitAsset::register($this);

$js = <<<JS
$('form').on('submit', function(event) {
  $('.loading').show();
});
JS;

$this->registerJs($js);

?>

    <?php
    \yii\bootstrap\Alert::begin([
        'closeButton' => false,
        'options' => [
            'class' => 'alert alert-info',
        ],
    ]);
    ?>
    <p>
        <?= AmosCwh::t('wizard', 'Benvenuto nella configurazione di <strong>{contents}</strong>', [
            'contents' => $Content->label
        ]) ?>
    </p>
    <?php
    \yii\bootstrap\Alert::end();
    ?>

    <div class="loading" id="loader" hidden></div>

    <?php $form = \open20\amos\core\forms\ActiveForm::begin() ?>
    <div class="col-sm-6">
        <?= $form->field($Content, 'label') ?>
    </div>
    <div class="col-sm-6">
        <?= $form->field($Content, 'tablename') ?>
    </div>
    <div class="col-sm-6">
        <?= $form->field($Content, 'classname') ?>
    </div>
    <div class="col-sm-6">
        <?= $form->field($Content, 'status_attribute')->widget(\open20\amos\core\forms\editors\Select::className(), ['data' => $Content->modelAttributes]) ?>
    </div>
    <?php if (!empty($Content->statuses)): ?>
        <div class="col-sm-6">
            <?= $form->field($Content, 'status_value')->radioList($Content->statuses) ?>
        </div>
    <?php endif; ?>
    <hr/>
    <div class="col-sm-12 ">
        <?= \open20\amos\core\forms\CloseSaveButtonWidget::widget([
            'model' => $Content,
            'urlClose' => '/cwh/configuration/wizard'
        ])
        ?>
    </div>
    <?php \open20\amos\core\forms\ActiveForm::end() ?>
