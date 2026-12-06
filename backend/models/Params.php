<?php
namespace backend\models;

use Yii;

/**
 * This is the model class for table "params".
 *
 * @property integer $id
 */

class Params extends \yii\db\ActiveRecord {
    /**
     * @inheritdoc
     */
	 public $AddWhitelist;
	 public $Addrso_email;

    public static function tableName() {
        return 'params';
    }

	public static function getParams() {
		$session = Yii::$app->has('session') ? Yii::$app->session : null;
		if ($session !== null) {
			$params = $session->get('paramsRecord');
			if ($params instanceof self && (int)$params->id === 1) {
				return $params;
			}
		}

		$params = static::findOne(1);
		if ($params !== null && $session !== null) {
			$session->set('paramsRecord', $params);
		}
		return $params;
	}

	public function afterSave($insert, $changedAttributes) {
		parent::afterSave($insert, $changedAttributes);
		if ((int)$this->id === 1 && Yii::$app->has('session')) {
			Yii::$app->session->set('paramsRecord', $this);
		}
	}

    /**
     * @inheritdoc
     */
    public function rules() {
        return [
            [['sell_date'], 'required'],
			[['remote_users'],'string'],
			[['rso_email'],'safe'],
			[['sell_date'], 'string', 'max' => 5],
			[['log_rotate'],'integer'],
			[['whitelist'],'safe'],
			['Addrso_email', 'filter', 'filter' => 'trim'],
			['Addrso_email', 'email'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
			'remote_users' => 'Remote Users File',
			'rso_email'=> 'Email RSO Report To',
			'sell_date' => 'Badge Sales Start Date (MM-DD)',
			'sku_student'=>'CIO Student Wristband SKU',
			'sku_wc_discount'=>'Work Credits SKU',
        ];
    }
}
