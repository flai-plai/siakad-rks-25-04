<?php

use app\models\StudyPrograms;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\LecturerSearch $searchModel */

$this->title = 'Dosen';
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<p><?= Html::a('Tambah Dosen', ['create'], ['class' => 'btn btn-success']) ?></p>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => SerialColumn::class],
        'nidn',
        'name',
        'email:email',
        [
            'attribute' => 'study_program_id',
            'label' => 'Program Studi',
            'value' => 'studyProgram.name',
            'filter' => ArrayHelper::map(StudyPrograms::find()->orderBy('name')->all(), 'id', 'name'),
        ],
        [
            'attribute' => 'is_active',
            'value' => static fn ($model) => $model->is_active ? 'Aktif' : 'Nonaktif',
            'filter' => false,
        ],
        [
            'class' => ActionColumn::class,
            'buttonOptions' => ['class' => 'text-body me-2'],
        ],
    ],
]) ?>
