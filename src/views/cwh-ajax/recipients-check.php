<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh\views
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

use open20\amos\admin\AmosAdmin;
use open20\amos\admin\models\UserProfile;
use open20\amos\core\helpers\Html;
use open20\amos\core\icons\AmosIcons;
use open20\amos\core\views\AmosGridView;
use open20\amos\cwh\AmosCwh;
use yii\data\ActiveDataProvider;

/**
 * @var \yii\web\View $this
 * @var string $validators
 * @var string $publicationRule
 * @var string $tagValues
 * @var string $scopes
 * @var string $searchName
 * @var \yii\db\ActiveQuery $query
 * @var string $labelSuffix
 */


$labelSuffix = strip_tags($labelSuffix);
?>
<div id='recipients-grid' data-pjax-container='' data-pjax-timeout='1000'>
<?php if(!empty($validators)): ?>
    <strong><?= AmosCwh::t('amoscwh', '#3col_sender_label{labelSuffix}', ['labelSuffix' => $labelSuffix])?>: </strong><?= $validators ?><br/>
<?php endif; ?>
<?php if(!empty($publicationRule)): ?>
    <strong><?= AmosCwh::t('amoscwh', '#3col_recipients_label{labelSuffix}', ['labelSuffix' => $labelSuffix])?>: </strong><?= $publicationRule ?><br/>
<?php endif; ?>
<?php if(!empty($tagValues)): ?>
    <strong><?= AmosCwh::t('amoscwh', 'Tags') ?>: </strong><?= $tagValues ?><br/>
<?php endif; ?>
<?php if(!empty($scopes)): ?>
    <strong><?= AmosCwh::t('amoscwh', 'Scopes') ?>: </strong><?= $scopes ?><br/>
<?php endif; ?>

<div class="search-recipients">
    <div class="container-tools">
        <div class="col-xs-12">
            <div class="col-sm-6 col-sm-push-6 btn-search-recipients-check">
                <?= Html::input('text', null, $searchName, [
                    'id' => 'search-recipients',
                    'class' => 'form-control pull-left',
                    'placeholder' => AmosCwh::t('amoscwh', 'Search ...')
                ]) ?>
                <?= Html::a(AmosIcons::show('search'),
                    null,
                    [
                        'id' => 'search-recipients-btn',
                        'class' => 'btn btn-tools-secondary',
                    ])
                ?>
                <?= Html::a(AmosIcons::show('close'),
                    null,
                    [
                        'id' => 'reset-search-recipients-btn',
                        'class' => 'btn btn-danger-inverse',
                        'alt' => AmosCwh::t('amoscwh', 'Cancel recipient search')
                    ])
                ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xs-12">
         <?= AmosGridView::widget([
             'dataProvider' => new ActiveDataProvider(['query' => $query]),
             'columns' => [
                 'photo' => [
                     'headerOptions' => [
                         'id' => AmosAdmin::t('amosadmin', 'Photo'),
                     ],
                     'contentOptions' => [
                         'headers' => AmosAdmin::t('amosadmin', 'Photo'),
                     ],
                     'label' => AmosAdmin::t('amosadmin', 'Photo'),
                     'format' => 'raw',
                     'value' => function ($model) {
                         /** @var UserProfile $model */
                         $url = $model->getAvatarUrl();
                         $viewUrl = "/".AmosAdmin::getModuleName()."/user-profile/view?id=" . $model->id;
                         $img = Html::tag('div', Html::img($url, [
                             'class' => Yii::$app->imageUtility->getRoundImage($model)['class'],
                             'style' => "margin-left: " . Yii::$app->imageUtility->getRoundImage($model)['margin-left'] . "%; margin-top: " . Yii::$app->imageUtility->getRoundImage($model)['margin-top'] . "%;",
                             'alt' => $model->getNomeCognome()
                         ]),
                             ['class' => 'container-round-img-sm']);
                         $options = ['title' =>  AmosAdmin::t('amosadmin', 'Apri il profilo di {nome_profilo}', ['nome_profilo' => $model->nomeCognome])];
                         return Html::a($img, $viewUrl, $options);
                     }
                 ],
                 'name' => [
                     'attribute' => 'nomeCognome',
                     'headerOptions' => [
                         'id' => AmosAdmin::t('amosadmin', 'Name'),
                     ],
                     'contentOptions' => [
                         'headers' => AmosAdmin::t('amosadmin', 'Name'),
                     ],
                     'label' => AmosAdmin::t('amosadmin', 'Name'),
                     'value' => function($model){
                         /** @var UserProfile $model */
                         return Html::a($model->nomeCognome, ['/'.AmosAdmin::getModuleName().'/user-profile/view', 'id' => $model->id ], [
                             'title' => AmosAdmin::t('amosadmin', 'Apri il profilo di {nome_profilo}', ['nome_profilo' => $model->nomeCognome])
                         ]);
                     },
                     'format' => 'html'
                 ],
                 'status' => [
                     'attribute' => 'status',
                     'headerOptions' => [
                         'id' => AmosAdmin::t('amosadmin', 'Status'),
                     ],
                     'contentOptions' => [
                         'headers' => AmosAdmin::t('amosadmin', 'Status'),
                     ],
                     'label' => AmosAdmin::t('amosadmin', 'Status'),
                     'value' => function ($model) {
                         /** @var UserProfile $model */
                         return $model->hasWorkflowStatus() ? AmosAdmin::t('amosadmin', $model->getWorkflowStatus()->getLabel()) : '--';
                     }
                 ]
             ],
         ]);
         ?>
        </div>
    </div>
</div>
