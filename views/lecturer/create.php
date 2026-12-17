<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lecturers $model */

$this->title = 'Create Lecturers';
$this->params['breadcrumbs'][] = ['label' => 'Lecturers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lecturers-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
