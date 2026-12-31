<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Mata Kuliah';
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<p><?= Html::a('Tambah Mata Kuliah', ['create'], ['class' => 'btn btn-success']) ?></p>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'code',
        'name',
        'credits',
        'studyProgram.name',
        [
            'format' => 'raw',
            'value' => static fn ($model) => Html::a('Lihat', ['view', 'id' => $model->id])
                . ' · ' . Html::a('Ubah', ['update', 'id' => $model->id]),
        ],
    ],
]) ?>
