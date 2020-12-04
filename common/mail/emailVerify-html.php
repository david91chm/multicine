<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

//$verifyLink = Yii::$app->urlApi->createAbsoluteUrl(['account/key', 'token' => $user->verification_token]);
$person = \api\models\Person::findOne(["userId"=>$user->id])
?>
<div class="verify-email">
    <p>Hola <?= Html::encode($person->firstName . " " . $person->lastName) ?>,</p>

    <p>Tu código de activación es:</p>
	<h2><?= $user->verification_token ?></h2>
    <p><?php //Html::a(Html::encode('Aquí'), $verifyLink) ?></p>
</div>
