<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\StudyPrograms $model */

$this->title = ($model->isNewRecord ? 'Tambah' : 'Ubah') . ' Program Studi';
$this->params['breadcrumbs'][] = ['label' => 'Program Studi', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin() ?>
<?= $form->field($model, 'code')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'degree')->textInput(['maxlength' => true]) ?>
<?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
<?php ActiveForm::end() ?>
